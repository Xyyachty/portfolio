import tkinter as tk
import random
from PIL import Image, ImageTk  # for resizing images
import pygame
import sys
import time
import subprocess

# ========================ss
# GAME SETTINGS
# ========================ss
SCREEN_WIDTH = 650
SCREEN_HEIGHT = 700
PLATFORM_HEIGHT = 40
SCROLL_THRESH = SCREEN_HEIGHT // 3
GRAVITY = 0.8
MAX_PLATFORMS = 50
FPS = 100
MOVE_SPEED = 8
JUMP_STRENGTH = -SCREEN_HEIGHT // 30
PLATFORM_WIDTH_RANGE = (1000, 200)

# ========================
# GAME STATE
# ========================
scroll = 30
game_over = False
game_paused = False
game_over_panel_shown = False  # Flag to prevent multiple game over panels
score = 0
high_score = 25
level = 1
max_level = 5
last_level_up_score = 0  # Track when we last leveled up
game_start_time = 0  # Track game start time for time-based scoring
moving_platforms_count = 5  # Track number of moving platforms in level 2
flying_enemies = []  # List to hold flying enemies
last_enemy_spawn_time = 0  # Track when we last spawned a flying enemy
lives = 0  # Player lives - start with 0, must collect life items
life_items = []  # List to hold life collectibles
power_up_items = []  # List to hold power-up collectibles

# Background transition state
bg_transition_active = False
bg_transition_start_time = 5
bg_transition_duration = 5.00  # seconds - increased for smoother transition
bg_old_image = None
bg_new_image = None
bg_transition_alpha = 5
bg_index = 0  # Track current background index for cycling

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
    global canvas, bg_imgs, bg_id, platform_imgs, player_img_right, player_img_left, keys, player, platforms
    global score_text, level_text, pause_button, pause_menu_frame

    # Initialize pygame mixer for sound effects
    pygame.mixer.init()

    # Load sound effects
    try:
        jump_sound = pygame.mixer.Sound("cartoon-jump-sound-effect_MakfgVuo.mp3")
        jump_sound.set_volume(0.5)
    except:
        jump_sound = None

    def play_jump_sound():
        try:
            jump_sound.play()
        except:
            pass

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
        "LOOP_BACKGROUND.png",
       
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

    # Create multiple background instances for scrolling loop
    bg_ids = []
    for i in range(3):
        bg_index = i % len(bg_imgs)  # Cycle through available backgrounds
        bg_ids.append(canvas.create_image(0, -i * SCREEN_HEIGHT, image=bg_imgs[bg_index], anchor="nw"))

    # Create overlay for background transitions
    bg_overlay_id = canvas.create_image(0, 0, image=bg_imgs[0], anchor="nw", state="hidden")

    # LOAD PLATFORM IMAGES
    platform_files = [
        "Corals 1.png"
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
    character_image_files = {
        "spongebob": {"right": "Character_Spongebob.png", "left": "Character_Spongebob (1).png"},
        "patrick": {"right": "Patrick3.png", "left": "Patrick2.png"},
        "squidward": {"right": "squidward_right.png", "left": "squidward_left.png"}
    }

    try:
        char_files = character_image_files.get(selected_character, character_image_files["spongebob"])
        player_img_right = tk.PhotoImage(file=char_files["right"])
        player_img_left = tk.PhotoImage(file=char_files["left"])
    except:
        player_img_right = tk.PhotoImage(width=100, height=100)
        player_img_right.put("#FF0000", (0, 0, 50, 50))
        player_img_left = player_img_right  # Use same fallback for both

    # LOAD FLYING ENEMY IMAGE (animated GIF)
    try:
        flying_enemy_img = tk.PhotoImage(file="Flying.gif")
        # Get number of frames in the GIF
        flying_enemy_frames = []
        try:
            while True:
                flying_enemy_frames.append(tk.PhotoImage(file="jellyfish.png", format=f"gif -index {len(flying_enemy_frames)}"))
        except tk.TclError:
            pass  # End of frames
        if not flying_enemy_frames:
            flying_enemy_frames = [flying_enemy_img]
    except:
        flying_enemy_img = tk.PhotoImage(width=50, height=50)
        flying_enemy_img.put("#FF0000", (0, 0, 50, 50))  # Red fallback
        flying_enemy_frames = [flying_enemy_img]

    # LOAD LIFE COLLECTIBLE IMAGE
    try:
        life_img = tk.PhotoImage(file="Life-removebg-preview.png")
        # Create smaller version for UI display
        life_img_small = life_img.subsample(10, 10)  # Make it 1/3 size
        # Keep reference to prevent garbage collection
        life_img_small_ref = life_img_small
    except:
        life_img = tk.PhotoImage(width=30, height=30)
        life_img.put("#00FF00", (10, 10, 15, 15))  # Green fallback
        life_img_small = tk.PhotoImage(width=15, height=15)
        life_img_small.put("#00FF00", (15, 15, 50, 50))  # Green fallback small
        life_img_small_ref = life_img_small

    # LOAD POWER-UP COLLECTIBLE IMAGE
    try:
        power_up_img = tk.PhotoImage(file="drinks.png")
    except: 
        power_up_img = tk.PhotoImage(width=200, height=100)
        power_up_img.put("#FFFF00", (0, 0, 30, 30))  # Yellow fallback

    # INPUT
    keys = set()

    def on_key_press(e):
        global game_over
        if game_over:
            if e.keysym.lower() == "r":  # Restart
                canvas.delete("game_over")
                # Destroy button frame if exists
                for widget in root.winfo_children():
                    if isinstance(widget, tk.Frame) and widget != pause_menu_frame:
                        widget.destroy()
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
                                bg="Steel Blue", fg="white",
                                command=resume_game)
        button_font
        resume_btn.pack(pady=5)

        restart_btn = tk.Button(pause_menu_frame, text="Restart",
                                 font=("Arial", 14), width=12,
                                 bg="Steel Blue", fg="white",
                                 command=restart_game)
        restart_btn.pack(pady=5)

        exit_btn = tk.Button(pause_menu_frame, text="Exit",
                              font=("Arial", 14), width=12,
                              bg="Steel Blue", fg="white",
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

    def go_back_to_menu():
        """Quit the Tkinter game and launch the launcher menu"""
        try:
            # Launch the launcher.py script
            subprocess.Popen([sys.executable, "launcher.py"])
            root.quit()
        except Exception as e:
            print(f"Error launching menu: {e}")
            root.quit()

    # Pause button
    pause_img = tk.PhotoImage(file="Icon_Pause 1 (1).png")
    pause_button = tk.Button(root, image=pause_img,
                               command=toggle_pause, relief="flat",
                               bg="#333", borderwidth=0)
    pause_button.image = pause_img
    pause_button.place(x=SCREEN_WIDTH - 50, y=10, width=40, height=40)

    # ========================
    # ENTITIES
    # ========================

    class FlyingEnemy:
        def __init__(self, x, y):
            self.width = SCREEN_WIDTH // 20  # Smaller than player
            self.height = SCREEN_HEIGHT // 12
            self.x = x
            self.y = y
            self.speed = 80  # pixels per second, moderate speed
            self.direction = random.choice([-1, 1])  # Left or right
            self.last_time = time.time()
            self.animation_timer = 0
            self.current_frame = 0

            # Load and scale animation frames
            self.frames = []
            for frame in flying_enemy_frames:
                try:
                    scale_x = max(1, frame.width() // self.width)
                    scale_y = max(1, frame.height() // self.height)
                    scaled_frame = frame.subsample(scale_x, scale_y)
                    self.frames.append(scaled_frame)
                except:
                    self.frames.append(frame)

            if not self.frames:
                self.frames = [flying_enemy_img]

            self.image = self.frames[0]
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")
            canvas.tag_raise(self.id)

        @property
        def rect(self):
            return (self.x, self.y, self.x + self.width, self.y + self.height)

        def update(self, scroll_amount):
            current_time = time.time()
            delta_time = min(current_time - self.last_time, 1/30)
            self.last_time = current_time

            # Update animation
            self.animation_timer += 1
            if self.animation_timer >= 10:  # Change frame every 10 ticks (adjust for speed)
                self.animation_timer = 0
                self.current_frame = (self.current_frame + 1) % len(self.frames)
                self.image = self.frames[self.current_frame]
                canvas.itemconfig(self.id, image=self.image)

            # Smooth horizontal movement
            self.x += self.direction * self.speed * delta_time

            # Change direction at screen edges
            if self.x <= 0 or self.x + self.width >= SCREEN_WIDTH:
                self.direction *= -1

            # Move with scroll
            self.y += scroll_amount

            canvas.coords(self.id, self.x, self.y)

        def destroy(self):
            canvas.delete(self.id)

    class Life:
        def __init__(self, x, y):
            self.width = 30
            self.height = 30
            self.x = x
            self.y = y

            try:
                scale_x = max(1, life_img.width() // self.width)
                scale_y = max(1, life_img.height() // self.height)
                self.image = life_img.subsample(scale_x, scale_y)
            except:
                self.image = life_img

            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")
            canvas.tag_raise(self.id)

        @property
        def rect(self):
            return (self.x, self.y, self.x + self.width, self.y + self.height)

        def update(self, scroll_amount):
            self.y += scroll_amount
            canvas.coords(self.id, self.x, self.y)

        def destroy(self):
            canvas.delete(self.id)

    class PowerUp:
        def __init__(self, x, y):
            self.width = 30
            self.height = 30
            self.x = x
            self.y = y

            try:
                scale_x = max(1, power_up_img.width() // self.width)
                scale_y = max(1, power_up_img.height() // self.height)
                self.image = power_up_img.subsample(scale_x, scale_y)
            except:
                self.image = power_up_img

            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")
            canvas.tag_raise(self.id)

        @property
        def rect(self):
            return (self.x, self.y, self.x + self.width, self.y + self.height)

        def update(self, scroll_amount):
            self.y += scroll_amount
            canvas.coords(self.id, self.x, self.y)

        def destroy(self):
            canvas.delete(self.id)


    class Player:
        def __init__(self, x, y):
            self.width = SCREEN_WIDTH // 13
            self.height = SCREEN_HEIGHT // 8
            # x is center x given by caller; convert to left (since we use anchor="sw")
            self.x = x - self.width // 2
            # y is the bottom coordinate on the canvas (anchor="sw")
            self.y = y
            self.vel_y = 0.0
            self.on_ground = False
            self.jumping = False
            self.last_time = time.time()
            self.animation_timer = 0
            self.animation_frame = 0
            self.facing_right = True
            self.last_platform = None  # Track last platform for respawn
            self.damage_timer = 0  # Timer for damage blinking
            self.blinking = False  # Flag for damage blinking state

            # If your sprite image has transparent space under the feet, increase this
            # value until feet sit flush on the platform. Default = 10 pixels.
            self.foot_padding = 10

            try:
                self.image_right = player_img_right.subsample(5, 5)
                self.image_left = player_img_left.subsample(5, 5)
            except:
                self.image_right = player_img_right
                self.image_left = player_img_left
            self.image = self.image_right
            # Use bottom-left anchor ("sw") so canvas coords are (left, bottom)
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="sw")
            canvas.tag_raise(self.id)

        def set_pos(self, x, y):
            self.x, self.y = x, y
            canvas.coords(self.id, int(self.x), int(self.y))

        @property
        def rect(self):
            """
            Return a rect that corresponds to the visible body area.
            We offset the rect bottoms by foot_padding so collisions use the feet.
            Rect format: (left, top, right, bottom)
            """
            left = self.x
            bottom = self.y - self.foot_padding
            top = bottom - self.height
            right = self.x + self.width
            return (left, top, right, bottom)

        def update_animation(self):
            self.animation_timer += 1

            # Handle damage blinking
            if self.blinking:
                self.damage_timer += 1
                if self.damage_timer > 60:  # Blink for about 1 second (60 frames at 60 FPS)
                    self.blinking = False
                    self.damage_timer = 0
                    canvas.itemconfig(self.id, state="normal")  # Show player
                elif self.damage_timer % 10 < 5:  # Blink every 5 frames
                    canvas.itemconfig(self.id, state="hidden")  # Hide player
                else:
                    canvas.itemconfig(self.id, state="normal")  # Show player
                return

            if self.jumping:
                scale = 1.0 + 0.1 * abs(self.vel_y) / max(1, abs(JUMP_STRENGTH))
                angle = 5 * (self.animation_timer % 20 - 10) / 10
                self.image = self.create_animated_image(scale, angle)
            else:
                self.image = self.image_right if self.facing_right else self.image_left
            canvas.itemconfig(self.id, image=self.image)

        def create_animated_image(self, scale, angle):
            try:
                return self.image_right if self.facing_right else self.image_left
            except:
                return self.image_right if self.facing_right else self.image_left

        def take_damage(self):
            global lives, game_over
            lives -= 1
            if lives < 0:
                game_over = True
                return

            # Start blinking animation
            self.blinking = True
            self.damage_timer = 0

            # Respawn on last platform or starting position
            if self.last_platform:
                self.set_pos(self.last_platform.x + self.last_platform.width // 2 - self.width // 2,
                           self.last_platform.y - self.foot_padding)
            else:
                # Fallback to starting position
                self.set_pos(player_start_x - self.width // 2,
                           player_start_y)

            self.vel_y = 0
            self.on_ground = True
            self.jumping = False

        def move(self):
            global scroll, score, lives
            current_time = time.time()
            delta_time = min(current_time - self.last_time, 1/30)
            self.last_time = current_time

            dx, dy = 0, 0

            # Disable controls when blinking (taking damage)
            if not self.blinking:
                if "a" in keys or "Left" in keys:
                    dx = -MOVE_SPEED * delta_time * FPS
                    self.facing_right = False
                if "d" in keys or "Right" in keys:
                    dx = MOVE_SPEED * delta_time * FPS
                    self.facing_right = True


                if "space" in keys and self.on_ground and not self.jumping:
                    self.vel_y = JUMP_STRENGTH
                    self.on_ground = False
                    self.jumping = True
                    score += 200
                    play_jump_sound()

            self.vel_y += GRAVITY * delta_time * FPS
            dy += self.vel_y * delta_time * FPS

            if self.x + dx < 0:
                dx = -self.x
            if self.x + self.width + dx > SCREEN_WIDTH:
                dx = SCREEN_WIDTH - (self.x + self.width)

            # Use feet-bottom for collision checks (accounting for foot_padding)
            self.on_ground = False
            for p in platforms:
                if self.x < p.x + p.width and self.x + self.width > p.x:
                    old_feet_bottom = (self.y - self.foot_padding)
                    new_feet_bottom = old_feet_bottom + dy
                    # p.y is platform top (since Platform uses anchor="nw")
                    # Land when feet cross the platform top while moving downward
                    if old_feet_bottom <= p.y and new_feet_bottom >= p.y and self.vel_y > 0:
                        # Position player so that feet rest exactly on platform top
                        # Since canvas anchor is bottom (self.y), we must set:
                        self.y = p.y + self.foot_padding
                        dy = 0
                        self.vel_y = 0
                        self.on_ground = True
                        self.jumping = False
                        self.last_platform = p  # Track last platform for respawn
                        # play_land_sound()  # Commented out as landing sound is not needed

            # Check collision with flying enemies (only if not blinking/invincible, unless lives <= 0)
            if not self.blinking or lives <= 0:
                for enemy in flying_enemies[:]:
                    if rect_collide(self.rect, enemy.rect):
                        # Take damage directly when hit by flying enemy
                        self.take_damage()
                        # Destroy enemy on collision to prevent multiple hits
                        enemy.destroy()
                        flying_enemies.remove(enemy)
                        break

            # Check collision with life items
            for life in life_items[:]:
                if rect_collide(self.rect, life.rect):
                    lives = min(lives + 1, 3)  # Max 3 lives
                    life.destroy()
                    life_items.remove(life)
                    break

            # Check collision with power-ups
            for power_up in power_up_items[:]:
                if rect_collide(self.rect, power_up.rect):
                    # Power-up effect: high jump boost and +250 score
                    self.vel_y = JUMP_STRENGTH * 2  # Double jump strength for high jump
                    score += 250
                    power_up.destroy()
                    power_up_items.remove(power_up)
                    break


            scroll = 0
            if self.y - self.height <= SCROLL_THRESH:
                target_scroll = SCROLL_THRESH - (self.y - self.height)
                scroll_smoothing = 0.8  # Smooth camera follow
                scroll = target_scroll * scroll_smoothing

            self.update_animation()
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
        global scroll, game_over, game_paused, game_over_panel_shown, platforms, score, level, last_level_up_score
        global bg_transition_active, bg_transition_start_time, bg_old_image, bg_new_image, bg_transition_alpha
        global game_start_time, moving_platforms_count, flying_enemies, last_enemy_spawn_time, lives, life_items, keys, bg_index
        scroll = 0
        game_over, game_paused, game_over_panel_shown, score, level = False, False, False, 0, 1
        last_level_up_score = 0
        game_start_time = time.time()  # Reset game start time
        bg_transition_active = False
        bg_transition_alpha = 0
        bg_index = 0  # Reset background index
        moving_platforms_count = 0  # Reset moving platforms count
        last_enemy_spawn_time = 0  # Reset enemy spawn timer
        lives = 0  # Reset lives to 0
        keys.clear()  # Clear all pressed keys to prevent stuck inputs

        # Reset background positions for scrolling loop
        for i, bg_id in enumerate(bg_ids):
            canvas.coords(bg_id, 0, -i * SCREEN_HEIGHT)
            bg_index = i % len(bg_imgs)  # Cycle through available backgrounds
            canvas.itemconfigure(bg_id, image=bg_imgs[bg_index])

        canvas.itemconfigure(bg_overlay_id, state="hidden")

        for p in platforms:
            p.destroy()
        platforms.clear()

        # Clear flying enemies
        for enemy in flying_enemies:
            enemy.destroy()
        flying_enemies.clear()

        # Clear life items
        for life in life_items:
            life.destroy()
        life_items.clear()

        # Clear power-up items
        for power_up in power_up_items:
            power_up.destroy()
        power_up_items.clear()



        # recreate starting platform
        start_px = player_start_x - SCREEN_WIDTH // 10
        start_py = SCREEN_HEIGHT - SCREEN_HEIGHT // 14
        starting_platform = Platform(start_px, start_py, SCREEN_WIDTH // 5)
        platforms.append(starting_platform)

        # reset player position directly on top
        player.set_pos(player_start_x - player.width // 2,
                      start_py)
        player.vel_y = 0
        player.on_ground = True
        player.jumping = False  # Reset jumping flag on game reset
        player.last_platform = starting_platform  # Set initial platform
        player.blinking = False  # Reset blinking state
        player.damage_timer = 0  # Reset damage timer
        player.facing_right = True  # Reset facing direction
        player.animation_timer = 0  # Reset animation timer
        canvas.itemconfig(player.id, state="normal", image=player.image_right)  # Ensure player is visible with correct image
        canvas.coords(player.id, player.x, player.y)  # Update canvas position



    def spawn_platforms():
        global moving_platforms_count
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

        # Moving platforms logic: start from level 2 onwards
        if level >= 2:
            # Increase moving platform chance with level
            moving_chance = min(0.4 + (level - 2) * 0.1, 0.8)  # Max 80% chance at higher levels
            moving = random.random() < moving_chance
            if moving:
                moving_platforms_count += 1
        else:
            moving = False

        new_platform = Platform(p_x, p_y, p_w, moving)
        platforms.append(new_platform)

        # Randomly spawn life items on platforms (max 3 on screen)
        if len(life_items) < 3 and random.random() < 0.3:  # Increased to 30% chance for better gameplay
            life_x = p_x + random.randint(0, p_w - 30)  # 30 is life item width
            life_y = p_y - 35  # Position above platform
            life_items.append(Life(life_x, life_y))

        # Randomly spawn power-ups on platforms (max 2 on screen)
        if len(power_up_items) < 2 and random.random() < 0.2:  # 20% chance
            power_up_x = p_x + random.randint(0, p_w - 30)  # 30 is power-up width
            power_up_y = p_y - 35  # Position above platform
            power_up_items.append(PowerUp(power_up_x, power_up_y))

    def spawn_flying_enemies():
        global last_enemy_spawn_time
        current_time = time.time()

        # Only spawn enemies from level 4 onwards
        if level < 4:
            return

        # Limit to 2 flying enemies on screen at once
        if len(flying_enemies) >= 2:
            return

        # Spawn every 5-10 seconds
        if current_time - last_enemy_spawn_time < random.randint(5, 10):
            return

        # Spawn at random horizontal position, above the current view
        enemy_x = random.randint(0, SCREEN_WIDTH - (SCREEN_WIDTH // 20))
        enemy_y = -SCREEN_HEIGHT // 10  # Start above the screen

        flying_enemies.append(FlyingEnemy(enemy_x, enemy_y))
        last_enemy_spawn_time = current_time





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
            for bg_id in bg_ids:
                canvas.itemconfigure(bg_id, image=bg_new_image)
            canvas.itemconfigure(bg_overlay_id, state="hidden")
            bg_transition_active = False
            bg_transition_alpha = 0

    def update_background_scroll(scroll_amount):
        """Update background positions for scrolling loop"""
        global bg_index
        for i, bg_id in enumerate(bg_ids):
            # Get current position
            x, y = canvas.coords(bg_id)
            # Move background down by scroll amount
            new_y = y + scroll_amount
            # If background has moved off screen, reposition to top
            if new_y >= SCREEN_HEIGHT:
                new_y -= 3 * SCREEN_HEIGHT
                # Cycle to next background image
                bg_index = (bg_index + 1) % len(bg_imgs)
                canvas.itemconfigure(bg_id, image=bg_imgs[bg_index])
            canvas.coords(bg_id, x, new_y)

    def check_level_up():
        global level, last_level_up_score, score
        level_up_threshold = 1 # Changed from 100 to 50
        current_level_target = level * level_up_threshold
        if score >= current_level_target and score > last_level_up_score:
            level += 1
            last_level_up_score = score
            show_level_up_message()
            update_all_platform_images()

    def show_game_over_panel():
        # Create semi-transparent overlay
        canvas.create_rectangle(0, 0, SCREEN_WIDTH, SCREEN_HEIGHT,
                                fill="black", stipple="gray50", tags="game_over")
        
        # Panel background
        panel_width = 400
        panel_height = 450
        panel_x = SCREEN_WIDTH // 2 - panel_width // 2
        panel_y = SCREEN_HEIGHT // 2 - panel_height // 2
        
        canvas.create_rectangle(panel_x, panel_y, panel_x + panel_width, panel_y + panel_height,
                                fill="#2a2a3e", outline="#4a4a6e", width=3, tags="game_over")
        
        # Title
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 50,
                           text="GAME OVER", font=("Arial", 36, "bold"),
                           fill="#ff4444", tags="game_over")
        
        # Divider line
        canvas.create_line(panel_x + 40, panel_y + 90, panel_x + panel_width - 40, panel_y + 90,
                           fill="#4a4a6e", width=2, tags="game_over")
        
        # Score section
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 130,
                           text="SCORE", font=("Arial", 14, "bold"),
                           fill="#888", tags="game_over")
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 160,
                           text=f"{score}", font=("Arial", 32, "bold"),
                           fill="white", tags="game_over")
        
        # High Score section
        global high_score
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 210,
                           text="HIGHEST SCORE", font=("Arial", 14, "bold"),
                           fill="#888", tags="game_over")
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 240,
                           text=f"{high_score}", font=("Arial", 28, "bold"),
                           fill="#FFD700", tags="game_over")
        
        # Level section
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 285,
                           text=f"Level Reached: {level}", font=("Arial", 16),
                           fill="#aaaaaa", tags="game_over")
        
        # Divider line
        canvas.create_line(panel_x + 40, panel_y + 315, panel_x + panel_width - 40, panel_y + 315,
                           fill="#4a4a6e", width=2, tags="game_over")
        
        # Create button frame
        button_frame = tk.Frame(root, bg="#2a2a3e")
        button_frame.place(x=panel_x + 50, y=panel_y + 330, width=panel_width - 100, height=100)
        
        # Play Again button
        play_again_btn = tk.Button(button_frame, text="PLAY AGAIN",
                                    font=("Arial", 14, "bold"),
                                    bg="#4CAF50", fg="white",
                                    activebackground="#45a049",
                                    relief="flat", bd=0,
                                    cursor="hand2",
                                    command=lambda: restart_from_game_over(button_frame))
        play_again_btn.pack(fill="x", pady=5)
        
        # Back to Menu button
        menu_btn = tk.Button(button_frame, text="BACK TO MENU",
                              font=("Arial", 14, "bold"),
                              bg="#2196F3", fg="white",
                              activebackground="#1976D2",
                              relief="flat", bd=0,
                              cursor="hand2",
                              command=lambda: go_back_to_menu())
        menu_btn.pack(fill="x", pady=5)
        
        # Exit button
        exit_btn = tk.Button(button_frame, text="EXIT",
                             font=("Arial", 14, "bold"),
                             bg="#f44336", fg="white",
                             activebackground="#da190b",
                             relief="flat", bd=0,
                             cursor="hand2",
                             command=exit_game)
        exit_btn.pack(fill="x", pady=5)

    def restart_from_game_over(button_frame):
        """Helper function to restart game and clean up game over panel"""
        global game_over
        canvas.delete("game_over")
        button_frame.destroy()
        reset_game()
        game_over = False

    # Score & Level display
    score_text = canvas.create_text(10, 10, text="Score: 0", font=("Arial", 16, "bold"),
                                   fill="white", anchor="nw")
    level_text = canvas.create_text(10, 35, text="Level: 1", font=("Arial", 16, "bold"),
                                   fill="white", anchor="nw")

    # Lives display below score/level text (small version)
    lives_display = []
    for i in range(3):
        x_pos = 10 + (i * 30)  # Position from left edge, even smaller spacing
        life_icon = canvas.create_image(x_pos, 60, image=life_img_small, anchor="nw")
        lives_display.append(life_icon)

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
        global scroll, game_over, game_over_panel_shown, score, high_score
        if not game_over and not game_paused:
            check_level_up()
            update_bg_transition()  # Update background transition

            scroll = player.move()
            update_background_scroll(scroll)  # Update background scrolling
            spawn_platforms()
            spawn_flying_enemies()

            # Update platforms
            for p in platforms[:]:
                p.update(scroll)
                if p.y > SCREEN_HEIGHT:
                    p.destroy()
                    platforms.remove(p)

            # Ensure player stays on top of platforms
            canvas.tag_raise(player.id)

            # Update flying enemies
            for enemy in flying_enemies[:]:
                enemy.update(scroll)
                if enemy.y > SCREEN_HEIGHT:
                    enemy.destroy()
                    flying_enemies.remove(enemy)

            # Update life items
            for life in life_items[:]:
                life.update(scroll)
                if life.y > SCREEN_HEIGHT:
                    life.destroy()
                    life_items.remove(life)

            # Update power-up items
            for power_up in power_up_items[:]:
                power_up.update(scroll)
                if power_up.y > SCREEN_HEIGHT:
                    power_up.destroy()
                    power_up_items.remove(power_up)




            # Update UI
            canvas.itemconfig(score_text, text=f"Score: {score}")
            canvas.itemconfig(level_text, text=f"Level: {level}")

            # Update lives display
            for i in range(3):
                if i < lives:
                    canvas.itemconfig(lives_display[i], image=life_img_small)
                else:
                    # Create empty image for hidden state
                    empty_img = tk.PhotoImage(width=5, height=10)
                    empty_img.put("", (0, 0, 5, 10))
                    canvas.itemconfig(lives_display[i], image=empty_img)


            if player.y - player.height > SCREEN_HEIGHT:
                # Player fell off screen
                if lives > 0:
                    # Player has lives - take damage and respawn
                    player.take_damage()
                else:
                    # No lives left - game over
                    if score > high_score:
                        high_score = score
                    game_over = True
        elif game_over and not game_over_panel_shown:
            show_game_over_panel()
            game_over_panel_shown = True

        root.after(int(1000 / FPS), game_loop)

    game_loop()


# ========================
# RUN
# ========================
build_game()
root.mainloop()