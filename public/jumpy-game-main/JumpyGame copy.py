import tkinter as tk
import random
from PIL import Image, ImageTk  # for resizing images
import pygame
import sys
import time


# ========================ss
# GAME SETTINGS
# ========================ss
SCREEN_WIDTH = 650
SCREEN_HEIGHT = 700
PLATFORM_HEIGHT = 100
SCROLL_THRESH = SCREEN_HEIGHT // 3
GRAVITY = 0.8
MAX_PLATFORMS = 50
FPS = 100
MOVE_SPEED = 10
JUMP_STRENGTH = -SCREEN_HEIGHT // 25

# ========================
# GAME STATE
# ========================
scroll = 10
game_over = False
game_paused = False
score = 0
high_score = 25
level = 1
max_level = 5
last_level_up_score = 0  # Track when we last leveled up
combo_count = 0
combo_timer = 0
game_start_time = 0  # Track game start time for time-based scoring
platform_landings = 0  # Track number of platform landings
time_bonus = 0  # Time-based bonus points
level_bonus = 0  # Level completion bonus points
combo_bonus_total = 0  # Total combo bonus points
has_jumped = False  # Track if player has made their first jump

# Background transition state
bg_transition_active = False
bg_transition_start_time = 0
bg_transition_duration = 1.0  # seconds
bg_old_image = None
bg_new_image = None
bg_transition_alpha = 0

# Character selection from command line
selected_character = sys.argv[1] if len(sys.argv) > 1 else "spongebob"

# ========================
# MAIN ROOT
# ========================
root = tk.Tk()
root.title("Jumpy Game")

# Center the window on the screen
window_width = 650
window_height = 700
screen_width = root.winfo_screenwidth()
screen_height = root.winfo_screenheight()
center_x = int(screen_width/2 - window_width/2)
center_y = int(screen_height/2 - window_height/2)
root.geometry(f'{window_width}x{window_height}+{center_x}+{center_y}')

root.configure(bg="#1e1e2e")
root.resizable(False, False)


# ============================================================
# ======================== GAME CODE =========================
# ============================================================
def build_game():
    global canvas, bg_imgs, bg_id, platform_imgs, player_img, keys, player, platforms
    global score_text, level_text, pause_button, pause_menu_frame

    # Initialize pygame mixer for sound effects
    pygame.mixer.init()

    # Load sound effects
    try:
        land_sound = pygame.mixer.Sound("cartoon-jump-sound-effect_MakfgVuo.mp3")  # Reuse jump sound for landing
        land_sound.set_volume(0.5)
    except:
        land_sound = None

    def play_land_sound():
        if land_sound:
            land_sound.play()

    # Load background music
    try:
        pygame.mixer.music.load("Spongebob SquarePants_ Closing Theme Song (INCOMPLETE).mp3")
        pygame.mixer.music.set_volume(0.3)
        pygame.mixer.music.play(-1)  # Loop indefinitely
    except:
        print("Warning: Could not load background music")


    canvas = tk.Canvas(root, width=SCREEN_WIDTH, height=SCREEN_HEIGHT, highlightthickness=0)
    canvas.pack()

    # LOAD BACKGROUNDS
    bg_files = [
        "BackgroundMenu.png",
        "Trees_BG.png",
        "Winter_BG.png",
        "BigTree_BG.png",
        "Night_Krusty_BG.png"
    ]

    bg_imgs = []
    for bg_file in bg_files:
        try:
            img = Image.open(bg_file).resize((SCREEN_WIDTH, SCREEN_HEIGHT))
            bg_imgs.append(ImageTk.PhotoImage(img))
        except Exception:
            default_img = tk.PhotoImage(width=SCREEN_WIDTH, height=SCREEN_HEIGHT)
            default_img.put("#000000", (0, 0, SCREEN_WIDTH, SCREEN_HEIGHT))
            bg_imgs.append(default_img)

    bg_id = canvas.create_image(0, 0, image=bg_imgs[0], anchor="nw")
    # Create overlay for background transitions
    bg_overlay_id = canvas.create_image(0, 0, image=bg_imgs[0], anchor="nw", state="hidden")

    # LOAD PLATFORM IMAGES
    platform_files = [
        "Platform_Winter.png",
        "Platform_Spaces.png",
        "Platform_Trees.png",
        "Platform_BigTree.png",
        "Platform_Krusty.png"
    ]

    platform_imgs = []
    for platform_file in platform_files:
        try:
            platform_imgs.append(tk.PhotoImage(file=platform_file))
        except:
            fallback_platform = tk.PhotoImage(width=100, height=PLATFORM_HEIGHT)
            fallback_platform.put("#8B4513", (0, 0, 100, PLATFORM_HEIGHT))
            platform_imgs.append(fallback_platform)


    # LOAD PLAYER IMAGE
    try:
        if selected_character == "spongebob":
            player_img = tk.PhotoImage(file="Character_Spongebob.png")
        elif selected_character == "patrick":
            player_img = tk.PhotoImage(file="Character_Patrick.png")  # Assuming this file exists
        elif selected_character == "squidward":
            player_img = tk.PhotoImage(file="Character_Squidward.png")  # Assuming this file exists
        else:
            player_img = tk.PhotoImage(file="Character_Spongebob.png")  # Default
    except:
        player_img = tk.PhotoImage(width=100, height=100)
        player_img.put("#FF0000", (0, 0, 50, 50))

    # INPUT
    keys = set()

    def on_key_press(e):
        global game_over
        if game_over:
            if e.keysym.lower() == "r":  # Restart
                canvas.delete("game_over")
                reset_game()
                game_over = False
            elif e.keysym == "Escape":  # Exit game
                root.quit()
            return

        if not game_paused:
            keys.add(e.keysym)

        if e.keysym == "Escape" and not game_over:
            toggle_pause()

    def on_key_release(e):
        if not game_paused and not game_over:
            keys.discard(e.keysym)

    root.bind("<KeyPress>", on_key_press)
    root.bind("<KeyRelease>", on_key_release)

    # ========================
    # PAUSE FUNCTIONALITY
    # ========================
    def toggle_pause():
        global game_paused
        if not game_over:
            game_paused = not game_paused
            if game_paused:
                show_pause_menu()
            else:
                hide_pause_menu()

    def show_pause_menu():
        global pause_menu_frame
        canvas.create_rectangle(0, 0, SCREEN_WIDTH, SCREEN_HEIGHT,
                                fill="black", stipple="gray50",
                                tags="pause_overlay")
        
        pause_menu_frame = tk.Frame(root, bg="#2a2a3e", bd=3, relief="raised")
        pause_menu_frame.place(x=SCREEN_WIDTH // 2 - 150, y=SCREEN_HEIGHT // 2 - 150,
                               width=300, height=300)

        pause_title = tk.Label(pause_menu_frame, text="PAUSED",
                               font=("Arial", 20, "bold"),
                               fg="white", bg="#2a2a3e")
        pause_title.pack(pady=10)
        
        global high_score
        high_score_label = tk.Label(pause_menu_frame, text=f"High Score: {high_score}",
                                    font=("Arial", 14), fg="gold", bg="#2a2a3e")
        high_score_label.pack(pady=5)

        resume_btn = tk.Button(pause_menu_frame, text="Resume",
                               font=("Arial", 14), width=12,
                               bg="#4CAF50", fg="white",
                               command=resume_game)
        resume_btn.pack(pady=5)

        restart_btn = tk.Button(pause_menu_frame, text="Restart",
                                font=("Arial", 14), width=12,
                                bg="#FF9800", fg="white",
                                command=restart_game)
        restart_btn.pack(pady=5)

        exit_btn = tk.Button(pause_menu_frame, text="Exit",
                             font=("Arial", 14), width=12,
                             bg="#F44336", fg="white",
                             command=exit_game)
        exit_btn.pack(pady=5)

    def hide_pause_menu():
        global pause_menu_frame
        canvas.delete("pause_overlay")
        if pause_menu_frame:
            pause_menu_frame.destroy()
            pause_menu_frame = None

    def resume_game():
        global game_paused
        game_paused = False
        hide_pause_menu()

    def restart_game():
        global game_paused
        game_paused = False
        hide_pause_menu()
        reset_game()

    def exit_game():
        root.quit()

    # Pause button
    pause_img = tk.PhotoImage(file="Icon_Pause 1 (1).png")
    pause_button = tk.Button(root, image=pause_img,
                             command=toggle_pause, relief="flat",
                             bg="#333", borderwidth=0)
    pause_button.image = pause_img
    pause_button.place(x=SCREEN_WIDTH - 150, y=10, width=40, height=40)

    # ========================
    # ENTITIES
    # ========================
    class Player:
        def __init__(self, x, y):
            self.width = SCREEN_WIDTH // 13
            self.height = SCREEN_HEIGHT // 8
            self.x = x - self.width // 2
            self.y = y - self.height // 2
            self.vel_y = 0.0
            self.on_ground = False
            self.jumping = False
            self.last_time = time.time()
            try:
                self.image = player_img.subsample(5, 5)
            except:
                self.image = player_img
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")

        def set_pos(self, x, y):
            self.x, self.y = x, y
            # Use integer coordinates for canvas to avoid sub-pixel rendering issues
            canvas.coords(self.id, int(self.x), int(self.y))

        @property
        def rect(self):
            return (self.x, self.y, self.x + self.width, self.y + self.height)


        def move(self):
            global scroll, score, combo_timer, has_jumped
            current_time = time.time()
            delta_time = min(current_time - self.last_time, 1/30)  # Cap at 30 FPS minimum
            self.last_time = current_time

            dx, dy = 0, 0

            # Movement (simplified - no speed boost)
            if "a" in keys or "Left" in keys:
                dx = -MOVE_SPEED * delta_time * FPS
            if "d" in keys or "Right" in keys:
                dx = MOVE_SPEED * delta_time * FPS

            # Handle jumping (simplified - no double jump)
            if "space" in keys and self.on_ground and not self.jumping:
                self.vel_y = JUMP_STRENGTH
                self.on_ground = False
                self.jumping = True
                has_jumped = True  # Mark that player has jumped

            self.vel_y += GRAVITY * delta_time * FPS
            dy += self.vel_y * delta_time * FPS

            if self.x + dx < 0:
                dx = -self.x
            if self.x + self.width + dx > SCREEN_WIDTH:
                dx = SCREEN_WIDTH - (self.x + self.width)

            self.on_ground = False
            for p in platforms:
                if rect_collide(self.rect, (p.x, p.y, p.x + p.width, p.y + p.height), dy=dy):
                    if self.y + self.height <= p.y + self.vel_y and self.vel_y > 0:
                        self.y = p.y - self.height
                        dy = 0
                        self.vel_y = 0
                        self.on_ground = True
                        self.jumping = False  # Reset jumping flag when landing
                        play_land_sound()

            # Collision detection simplified - no barriers or power-ups

            scroll = 0
            if self.y <= SCROLL_THRESH and self.vel_y < 0:
                # Smooth camera scrolling based on player velocity for more natural feel
                # Use a lerp-like approach to smoothly follow the player's upward movement
                target_scroll = -dy
                scroll_smoothing = 0.7  # Adjust this value (0-1) for more/less smoothing
                scroll = target_scroll * scroll_smoothing
                # Remove continuous scoring - only score on platform landings

            self.set_pos(self.x + dx, self.y + dy + scroll)
            return scroll



    # HELPERS






    def rect_collide(a, b, dy=0):
        ax1, ay1, ax2, ay2 = a
        bx1, by1, bx2, by2 = b
        return (ax1 < bx2 and ax2 > bx1) and (ay1 + dy < by2 and ay2 + dy > by1)







    class Platform:
        def __init__(self, x, y, width, moving=False):
            self.x, self.y, self.width = x, y, width
            self.height = PLATFORM_HEIGHT
            self.moving = moving
            self.move_counter = random.randint(0, 50)
            self.direction = random.choice([-1, 1])
            self.speed = random.randint(1, 2)

            platform_img = get_current_platform_image()
            try:
                scale_x = max(1, platform_img.width() // self.width)
                scale_y = max(1, platform_img.height() // self.height)
                self.image = platform_img.subsample(scale_x, scale_y)
            except:
                self.image = platform_img
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")

        def update(self, scroll_amount):
            if self.moving:
                self.move_counter += 1
                self.x += self.direction * self.speed
                if self.move_counter >= 100 or self.x < 0 or self.x + self.width > SCREEN_WIDTH:
                    self.direction *= -1
                    self.move_counter = 0
            self.y += scroll_amount
            canvas.coords(self.id, self.x, self.y)

        def destroy(self):
            canvas.delete(self.id)

        def update_platform_image(self):
            platform_img = get_current_platform_image()
            try:
                scale_x = max(1, platform_img.width() // self.width)
                scale_y = max(1, platform_img.height() // self.height)
                self.image = platform_img.subsample(scale_x, scale_y)
            except:
                self.image = platform_img
            canvas.itemconfig(self.id, image=self.image)


    # HELPERS
    def get_current_platform_image():
        platform_index = min(level - 1, len(platform_imgs) - 1)
        return platform_imgs[platform_index]

    def rect_collide(a, b, dy=0):
        ax1, ay1, ax2, ay2 = a
        bx1, by1, bx2, by2 = b
        return (ax1 < bx2 and ax2 > bx1) and (ay1 + dy < by2 and ay2 + dy > by1)

    def reset_game():
        global scroll, game_over, game_paused, platforms, score, level, last_level_up_score
        global bg_transition_active, bg_transition_start_time, bg_old_image, bg_new_image, bg_transition_alpha
        global combo_count, combo_timer, game_start_time, platform_landings, time_bonus, level_bonus, combo_bonus_total, has_jumped
        scroll = 0
        game_over, game_paused, score, level = False, False, 0, 1
        last_level_up_score = 0
        combo_count, combo_timer = 0, 0
        game_start_time = time.time()  # Reset game start time
        platform_landings = 0
        time_bonus = 0
        level_bonus = 0
        combo_bonus_total = 0
        has_jumped = False  # Reset jump flag
        bg_transition_active = False
        bg_transition_alpha = 0
        canvas.itemconfigure(bg_id, image=bg_imgs[0])
        canvas.itemconfigure(bg_overlay_id, state="hidden")

        for p in platforms:
            p.destroy()
        platforms.clear()

        # recreate starting platform
        start_px = player_start_x - SCREEN_WIDTH // 10
        start_py = SCREEN_HEIGHT - SCREEN_HEIGHT // 14
        starting_platform = Platform(start_px, start_py, SCREEN_WIDTH // 5)
        platforms.append(starting_platform)

        # reset player position directly on top
        player.set_pos(player_start_x - player.width // 2,
                        start_py - player.height)
        player.vel_y = 0
        player.on_ground = True
        player.jumping = False  # Reset jumping flag on game reset


    def spawn_platforms():
        if len(platforms) >= MAX_PLATFORMS:
            return
        highest = min(platforms, key=lambda p: p.y)
        base_min, base_max = SCREEN_WIDTH // 10, SCREEN_WIDTH // 6
        width_reduction = (level - 1) * 10
        p_w = random.randint(max(50, base_min - width_reduction),
                              max(60, base_max - width_reduction))
        p_x = random.randint(0, SCREEN_WIDTH - p_w)
        # Reduce vertical gap between platforms for better gameplay feel
        min_gap = SCREEN_HEIGHT // 12 + (level - 1) * 3  # Reduced from //9
        max_gap = SCREEN_HEIGHT // 8 + (level - 1) * 6   # Reduced from //6
        p_y = highest.y - random.randint(min_gap, max_gap)
        moving = level >= 3 and random.random() < (level - 2) * 0.1
        platforms.append(Platform(p_x, p_y, p_w, moving))



    def show_level_up_message():
        level_up_text = canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2,
                                           text=f"LEVEL {level}!",
                                           font=("Lucida Sans", 28, "bold"),
                                           fill="#FFD700")
        root.after(2000, lambda: canvas.delete(level_up_text))

    def update_all_platform_images():
        for platform in platforms:
            platform.update_platform_image()

    def start_bg_transition(old_bg, new_bg):
        global bg_transition_active, bg_transition_start_time, bg_old_image, bg_new_image, bg_transition_alpha
        bg_transition_active = True
        bg_transition_start_time = time.time()
        bg_old_image = old_bg
        bg_new_image = new_bg
        bg_transition_alpha = 0
        canvas.itemconfigure(bg_overlay_id, image=new_bg, state="normal")

    def update_bg_transition():
        global bg_transition_active, bg_transition_alpha
        if not bg_transition_active:
            return

        elapsed = time.time() - bg_transition_start_time
        progress = min(elapsed / bg_transition_duration, 1.0)

        # Smooth easing function (ease-in-out cubic)
        if progress < 0.5:
            bg_transition_alpha = 4 * progress * progress * progress
        else:
            bg_transition_alpha = 1 - ((-2 * progress + 2) ** 3) / 2

        # Apply alpha to overlay (simulate fade by adjusting image)
        # Since Tkinter doesn't support alpha directly, we'll use a simple crossfade approach
        if progress >= 1.0:
            # Transition complete
            canvas.itemconfigure(bg_id, image=bg_new_image)
            canvas.itemconfigure(bg_overlay_id, state="hidden")
            bg_transition_active = False
            bg_transition_alpha = 0

    def check_level_up():
        global level, last_level_up_score, level_bonus, score
        if level < len(bg_imgs):
            level_up_threshold = 100
            current_level_target = level * level_up_threshold
            if score >= current_level_target and score > last_level_up_score:
                # Award level completion bonus
                level_completion_bonus = level * 50
                level_bonus += level_completion_bonus
                score += level_completion_bonus

                level += 1
                last_level_up_score = score
                show_level_up_message()
                bg_index = min(level - 1, len(bg_imgs) - 1)
                old_bg = bg_imgs[bg_index - 1] if bg_index > 0 else bg_imgs[0]
                new_bg = bg_imgs[bg_index]
                start_bg_transition(old_bg, new_bg)
                update_all_platform_images()

    def show_game_over_panel():
        canvas.create_rectangle(0, 0, SCREEN_WIDTH, SCREEN_HEIGHT,
                                fill="black", stipple="gray75", tags="game_over")

        canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 - 80,
                            text="GAME OVER", font=("Arial", 32, "bold"),
                            fill="red", tags="game_over")

        canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 - 40,
                            text=f"Final Score: {score}", font=("Arial", 24, "bold"),
                            fill="white", tags="game_over")

        # Score breakdown
        breakdown_y = SCREEN_HEIGHT // 2 - 10
        canvas.create_text(SCREEN_WIDTH // 2, breakdown_y,
                            text=f"Platform Landings: {platform_landings} × 10-50 = {sum(10 + (level-1)*5 for _ in range(platform_landings))}",
                            font=("Arial", 12), fill="cyan", tags="game_over")
        breakdown_y += 20
        canvas.create_text(SCREEN_WIDTH // 2, breakdown_y,
                            text=f"Combo Bonus: {combo_bonus_total}",
                            font=("Arial", 12), fill="yellow", tags="game_over")
        breakdown_y += 20
        canvas.create_text(SCREEN_WIDTH // 2, breakdown_y,
                            text=f"Level Bonus: {level_bonus}",
                            font=("Arial", 12), fill="green", tags="game_over")
        breakdown_y += 20
        canvas.create_text(SCREEN_WIDTH // 2, breakdown_y,
                            text=f"Time Bonus: {time_bonus}",
                            font=("Arial", 12), fill="magenta", tags="game_over")

        canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 + 50,
                            text=f"Level Reached: {level}", font=("Arial", 16),
                            fill="white", tags="game_over")

        global high_score
        canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 + 75,
                            text=f"High Score: {high_score}", font=("Arial", 16),
                            fill="gold", tags="game_over")

        canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 + 105,
                            text="Press R to Restart or ESC to Exit",
                            font=("Arial", 14), fill="yellow", tags="game_over")

    # Score & Level display
    score_text = canvas.create_text(10, 10, text="Score: 0", font=("Arial", 16, "bold"),
                                   fill="white", anchor="nw")
    level_text = canvas.create_text(10, 35, text="Level: 1", font=("Arial", 16, "bold"),
                                   fill="white", anchor="nw")

    # INITIALIZE
    global player_start_x, player_start_y, game_start_time
    player_start_x, player_start_y = SCREEN_WIDTH // 2, SCREEN_HEIGHT - SCREEN_HEIGHT // 5
    player = Player(player_start_x, player_start_y)
    platforms = [Platform(player_start_x - SCREEN_WIDTH // 10,
                          SCREEN_HEIGHT - SCREEN_HEIGHT // 14,
                          SCREEN_WIDTH // 5)]
    player.on_ground = True
    pause_menu_frame = None
    game_start_time = time.time()  # Initialize game start time

    # MAIN LOOP
    def game_loop():
        global scroll, game_over, combo_timer, score
        if not game_over and not game_paused:
            check_level_up()
            update_bg_transition()  # Update background transition

            # Update combo timer
            if combo_timer > 0:
                combo_timer -= 1
            else:
                combo_count = 0  # Reset combo if timer expires

            scroll = player.move()
            spawn_platforms()

            # Update platforms
            for p in platforms[:]:
                p.update(scroll)
                if p.y > SCREEN_HEIGHT:
                    p.destroy()
                    platforms.remove(p)




            # Update UI
            canvas.itemconfig(score_text, text=f"Score: {score}")
            canvas.itemconfig(level_text, text=f"Level: {level}")


            if player.y > SCREEN_HEIGHT:
                # Calculate time-based bonus (points per second survived)
                survival_time = time.time() - game_start_time
                time_bonus_points = int(survival_time * 2)  # 2 points per second
                time_bonus += time_bonus_points
                score += time_bonus_points
                show_floating_score(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 - 100, f"TIME BONUS +{time_bonus_points}", "#FF69B4")

                if score > high_score:
                    high_score = score
                game_over = True
        elif game_over:
            show_game_over_panel()

        root.after(int(1000 / FPS), game_loop)

    game_loop()


# ========================
# RUN
# ========================
build_game()
root.mainloop()
