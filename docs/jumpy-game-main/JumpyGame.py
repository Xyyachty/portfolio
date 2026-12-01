import tkinter as tk
from tkinter import simpledialog
import random
from PIL import Image, ImageTk
import pygame
import sys
import time
import subprocess
import os
import json

# ========================
# GAME SETTINGS
# ========================
SCREEN_WIDTH = 650
SCREEN_HEIGHT = 700
PLATFORM_HEIGHT = 40
SCROLL_THRESH = SCREEN_HEIGHT // 3
GRAVITY = 0.8
MAX_PLATFORMS = 50
FPS = 100
MOVE_SPEED = 8
JUMP_STRENGTH = -SCREEN_HEIGHT // 30
HIGH_SCORE_FILE = "highscore.dat"
LEADERBOARD_FILE = "leaderboard.json"

# ========================
# LEVEL CONFIGURATION
# ========================
LEVEL_THRESHOLDS = [0, 500, 1500, 3500, 6000, 10000, 15000, 22000, 30000, 40000, 55000]
LEVEL_NAMES = [
    "Bikini Bottom",
    "Jellyfish Fields",
    "Rock Bottom",
    "Kelp Forest",
    "Shell City",
    "The Flying Dutchman's Ship",
    "Atlantis",
    "Sandy's Treedome",
    "The Hash-Slinging Slasher's Kitchen",
    "The Surface World",
    "King Neptune's Palace"
]

# ========================
# LEADERBOARD
# ========================
def load_leaderboard():
    try:
        with open(LEADERBOARD_FILE, "r") as f:
            data = json.load(f)
            if isinstance(data, list):
                return data
    except (FileNotFoundError, json.JSONDecodeError, ValueError):
        pass
    return []

def save_leaderboard(entries):
    try:
        with open(LEADERBOARD_FILE, "w") as f:
            json.dump(entries, f, indent=2)
    except:
        pass

def add_to_leaderboard(name, score_val, level_reached, character):
    entries = load_leaderboard()
    entries.append({
        "name": name[:12],
        "score": score_val,
        "level": level_reached,
        "character": character,
        "date": time.strftime("%Y-%m-%d %H:%M")
    })
    entries.sort(key=lambda x: x["score"], reverse=True)
    entries = entries[:10]
    save_leaderboard(entries)
    return entries

def get_leaderboard():
    return load_leaderboard()

# ========================
# HIGH SCORE PERSISTENCE
# ========================
def load_high_score():
    try:
        with open(HIGH_SCORE_FILE, "r") as f:
            return int(f.read().strip())
    except (FileNotFoundError, ValueError):
        return 0

def save_high_score(score_val):
    try:
        with open(HIGH_SCORE_FILE, "w") as f:
            f.write(str(score_val))
    except:
        pass

# ========================
# PARTICLE SYSTEM
# ========================
class ParticleSystem:
    def __init__(self, canvas):
        self.canvas = canvas
        self.particles = []

    def emit(self, x, y, color, count=5, spread_x=20, spread_y=15, size=4):
        for _ in range(count):
            px = x + random.randint(-spread_x, spread_x)
            py = y + random.randint(-spread_y, spread_y)
            vx = random.uniform(-3, 3)
            vy = random.uniform(-5, -1)
            s = random.randint(max(2, size - 2), size + 2)
            life = random.randint(15, 30)
            pid = self.canvas.create_oval(px, py, px + s, py + s,
                                           fill=color, outline="", tags="particle")
            self.particles.append({"id": pid, "vx": vx, "vy": vy, "life": life, "s": s})

    def update(self):
        dead = []
        for i, p in enumerate(self.particles):
            p["life"] -= 1
            if p["life"] <= 0:
                dead.append(i)
                continue
            p["vy"] += 0.15
            p["vx"] *= 0.95
            coords = self.canvas.coords(p["id"])
            if coords:
                x1, y1, x2, y2 = coords
                self.canvas.coords(p["id"],
                                    x1 + p["vx"], y1 + p["vy"],
                                    x2 + p["vx"], y2 + p["vy"])
                shrink = 0.7 if p["life"] < 10 else 1.0
                cx, cy = (x1 + x2) / 2, (y1 + y2) / 2
                ns = p["s"] * shrink
                self.canvas.coords(p["id"],
                                    cx - ns / 2, cy - ns / 2,
                                    cx + ns / 2, cy + ns / 2)
        for i in sorted(dead, reverse=True):
            self.canvas.delete(self.particles[i]["id"])
            self.particles.pop(i)

    def clear(self):
        for p in self.particles:
            self.canvas.delete(p["id"])
        self.particles.clear()

# ========================
# GAME STATE
# ========================
scroll = 0
game_over = False
game_paused = False
game_over_panel_shown = False
score = 0
high_score = load_high_score()
level = 1
max_level = 10
last_level_up_score = 0
game_start_time = 0
moving_platforms_count = 0
flying_enemies = []
last_enemy_spawn_time = 0
lives = 0
life_items = []
power_up_items = []
combo_count = 0
combo_timer = 0
max_combo = 0
total_jumps = 0
enemies_dodged = 0
player_name = ""

# Background transition state
bg_transition_active = False
bg_transition_start_time = 5
bg_transition_duration = 5.00
bg_old_image = None
bg_new_image = None
bg_transition_alpha = 5
bg_index = 0

# Character selection from command line
selected_character = sys.argv[1] if len(sys.argv) > 1 else "spongebob"

# ========================
# MAIN ROOT
# ========================
root = tk.Tk()
root.title("Jumpy Game")

window_width = 650
window_height = 700
screen_width = root.winfo_screenwidth()
screen_height = root.winfo_screenheight()
center_x = int(screen_width / 2 - window_width / 2)
center_y = int(screen_height / 2 - window_height / 2)
root.geometry(f'{window_width}x{window_height}+{center_x}+{center_y}')

root.configure(bg="#1e1e2e")
root.resizable(False, False)


# ============================================================
# ======================== GAME CODE =========================
# ============================================================
def build_game():
    global canvas, bg_imgs, bg_id, platform_imgs, player_img_right, player_img_left, keys, player, platforms
    global score_text, level_text, pause_button, pause_menu_frame, particles, player_name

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
        pygame.mixer.music.play(-1)
    except:
        print("Warning: Could not load background music")

    canvas = tk.Canvas(root, width=SCREEN_WIDTH, height=SCREEN_HEIGHT, highlightthickness=0)
    canvas.pack()

    particles = ParticleSystem(canvas)

    # ========================
    # ASK PLAYER NAME BEFORE GAME
    # ========================
    root.withdraw()
    name_input = simpledialog.askstring("Jumpy Game", "Enter your name for the leaderboard:",
                                         parent=root)
    root.deiconify()
    player_name = (name_input or "Player")[:12]

    # LOAD BACKGROUNDS — cover scaling (fill window, maintain aspect ratio)
    bg_files = ["LOOP_BACKGROUND.png"]

    def load_bg_cover(file_path, target_w, target_h):
        """Load image and scale it to cover the target area, maintaining aspect ratio."""
        try:
            img = Image.open(file_path)
            orig_w, orig_h = img.size
            # Calculate scale factor to cover the target area
            scale = max(target_w / orig_w, target_h / orig_h)
            new_w = int(orig_w * scale)
            new_h = int(orig_h * scale)
            img = img.resize((new_w, new_h), Image.LANCZOS)
            return ImageTk.PhotoImage(img), new_w, new_h
        except Exception:
            img = tk.PhotoImage(width=target_w, height=target_h)
            img.put("#000000", (0, 0, target_w, target_h))
            return img, target_w, target_h

    bg_img, bg_w, bg_h = load_bg_cover("LOOP_BACKGROUND.png", SCREEN_WIDTH, SCREEN_HEIGHT)
    bg_imgs = [bg_img]

    # Center the background image on the canvas
    bg_offset_x = (SCREEN_WIDTH - bg_w) // 2
    bg_offset_y = (SCREEN_HEIGHT - bg_h) // 2
    bg_ids = [canvas.create_image(bg_offset_x, bg_offset_y, image=bg_img, anchor="nw")]

    # Second background for seamless scroll when first one moves off
    bg_ids.append(canvas.create_image(bg_offset_x, bg_offset_y - bg_h, image=bg_img, anchor="nw"))

    bg_overlay_id = canvas.create_image(bg_offset_x, bg_offset_y, image=bg_img, anchor="nw", state="hidden")

    # LOAD PLATFORM IMAGES
    platform_files = ["Corals 1.png"]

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
        player_img_left = player_img_right

    # LOAD FLYING ENEMY IMAGE
    try:
        flying_enemy_img = tk.PhotoImage(file="Flying.gif")
        flying_enemy_frames = []
        try:
            while True:
                flying_enemy_frames.append(tk.PhotoImage(file="jellyfish.png", format=f"gif -index {len(flying_enemy_frames)}"))
        except tk.TclError:
            pass
        if not flying_enemy_frames:
            flying_enemy_frames = [flying_enemy_img]
    except:
        flying_enemy_img = tk.PhotoImage(width=50, height=50)
        flying_enemy_img.put("#FF0000", (0, 0, 50, 50))
        flying_enemy_frames = [flying_enemy_img]

    # LOAD LIFE COLLECTIBLE IMAGE
    try:
        life_img = tk.PhotoImage(file="Life-removebg-preview.png")
        life_img_small = life_img.subsample(10, 10)
    except:
        life_img = tk.PhotoImage(width=30, height=30)
        life_img.put("#00FF00", (10, 10, 15, 15))
        life_img_small = tk.PhotoImage(width=15, height=15)
        life_img_small.put("#00FF00", (15, 15, 50, 50))

    empty_life_img = tk.PhotoImage(width=15, height=15)

    # LOAD POWER-UP COLLECTIBLE IMAGE
    try:
        power_up_img = tk.PhotoImage(file="drinks.png")
    except:
        power_up_img = tk.PhotoImage(width=200, height=100)
        power_up_img.put("#FFFF00", (0, 0, 30, 30))

    # INPUT
    keys = set()

    def on_key_press(e):
        global game_over
        if game_over:
            if e.keysym.lower() == "r":
                canvas.delete("game_over")
                for widget in root.winfo_children():
                    if isinstance(widget, tk.Frame) and widget != pause_menu_frame:
                        widget.destroy()
                particles.clear()
                reset_game()
                game_over = False
            elif e.keysym == "Escape":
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

        high_score_label = tk.Label(pause_menu_frame, text=f"High Score: {high_score}",
                                     font=("Arial", 14), fg="gold", bg="#2a2a3e")
        high_score_label.pack(pady=5)

        resume_btn = tk.Button(pause_menu_frame, text="Resume",
                                font=("Arial", 14), width=12,
                                bg="Steel Blue", fg="white",
                                command=resume_game)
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
        particles.clear()
        reset_game()

    def exit_game():
        root.quit()

    def go_back_to_menu():
        try:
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
            self.width = SCREEN_WIDTH // 20
            self.height = SCREEN_HEIGHT // 12
            self.x = x
            self.y = y
            self.speed = 80
            self.direction = random.choice([-1, 1])
            self.last_time = time.time()
            self.animation_timer = 0
            self.current_frame = 0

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
            delta_time = min(current_time - self.last_time, 1 / 30)
            self.last_time = current_time

            self.animation_timer += 1
            if self.animation_timer >= 10:
                self.animation_timer = 0
                self.current_frame = (self.current_frame + 1) % len(self.frames)
                self.image = self.frames[self.current_frame]
                canvas.itemconfig(self.id, image=self.image)

            self.x += self.direction * self.speed * delta_time

            if self.x <= 0 or self.x + self.width >= SCREEN_WIDTH:
                self.direction *= -1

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
            self.bob_timer = random.uniform(0, 6.28)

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
            self.bob_timer += 0.1
            bob = int(3 * abs(__import__('math').sin(self.bob_timer)))
            self.y += scroll_amount
            canvas.coords(self.id, self.x, self.y - bob)

        def destroy(self):
            canvas.delete(self.id)

    class PowerUp:
        def __init__(self, x, y):
            self.width = 30
            self.height = 30
            self.x = x
            self.y = y
            self.glow_timer = random.uniform(0, 6.28)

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
            self.glow_timer += 0.08
            self.y += scroll_amount
            canvas.coords(self.id, self.x, self.y)

        def destroy(self):
            canvas.delete(self.id)

    class Player:
        def __init__(self, x, y):
            self.width = SCREEN_WIDTH // 13
            self.height = SCREEN_HEIGHT // 8
            self.x = x - self.width // 2
            self.y = y
            self.vel_y = 0.0
            self.on_ground = False
            self.jumping = False
            self.last_time = time.time()
            self.animation_timer = 0
            self.animation_frame = 0
            self.facing_right = True
            self.last_platform = None
            self.damage_timer = 0
            self.blinking = False
            self.foot_padding = 10
            self.standing_on_platform = None

            try:
                self.image_right = player_img_right.subsample(5, 5)
                self.image_left = player_img_left.subsample(5, 5)
            except:
                self.image_right = player_img_right
                self.image_left = player_img_left
            self.image = self.image_right
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="sw")
            canvas.tag_raise(self.id)

        def set_pos(self, x, y):
            self.x, self.y = x, y
            canvas.coords(self.id, int(self.x), int(self.y))

        @property
        def rect(self):
            left = self.x
            bottom = self.y - self.foot_padding
            top = bottom - self.height
            right = self.x + self.width
            return (left, top, right, bottom)

        def update_animation(self):
            self.animation_timer += 1

            if self.blinking:
                self.damage_timer += 1
                if self.damage_timer > 60:
                    self.blinking = False
                    self.damage_timer = 0
                    canvas.itemconfig(self.id, state="normal")
                elif self.damage_timer % 10 < 5:
                    canvas.itemconfig(self.id, state="hidden")
                else:
                    canvas.itemconfig(self.id, state="normal")
                return

            self.image = self.image_right if self.facing_right else self.image_left
            canvas.itemconfig(self.id, image=self.image)

        def take_damage(self):
            global lives, game_over
            lives -= 1
            if lives < 0:
                game_over = True
                return

            self.blinking = True
            self.damage_timer = 0
            self.standing_on_platform = None

            if self.last_platform:
                self.set_pos(self.last_platform.x + self.last_platform.width // 2 - self.width // 2,
                           self.last_platform.y - self.foot_padding)
            else:
                self.set_pos(player_start_x - self.width // 2,
                           player_start_y)

            self.vel_y = 0
            self.on_ground = True
            self.jumping = False

        def move(self):
            global scroll, score, lives, combo_count, combo_timer, max_combo, total_jumps, high_score
            current_time = time.time()
            delta_time = min(current_time - self.last_time, 1 / 30)
            self.last_time = current_time

            dx, dy = 0, 0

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
                    self.standing_on_platform = None
                    total_jumps += 1

                    if combo_timer > 0:
                        combo_count += 1
                    else:
                        combo_count = 1
                    combo_timer = 60

                    multiplier = min(combo_count, 5)
                    base_score = 200
                    score += base_score * multiplier

                    if combo_count >= 2:
                        combo_text = canvas.create_text(
                            self.x + self.width // 2, self.y - self.height - 20,
                            text=f"{combo_count}x COMBO!",
                            font=("Arial", 14, "bold"),
                            fill="#FFD700",
                            tags="combo_text"
                        )
                        root.after(600, lambda: canvas.delete(combo_text))

                    particles.emit(
                        self.x + self.width // 2,
                        self.y - self.foot_padding,
                        "#FFFFFF", count=4, spread_x=15, spread_y=5, size=3
                    )

                    play_jump_sound()

            # Combo timer decay
            if combo_timer > 0:
                combo_timer -= 1
                if combo_timer <= 0:
                    combo_count = 0

            self.vel_y += GRAVITY * delta_time * FPS
            dy += self.vel_y * delta_time * FPS

            if self.x + dx < 0:
                dx = -self.x
            if self.x + self.width + dx > SCREEN_WIDTH:
                dx = SCREEN_WIDTH - (self.x + self.width)

            # ========================
            # MOVING PLATFORM CARRY
            # ========================
            # If standing on a moving platform, carry the player with it
            if self.standing_on_platform and self.on_ground:
                p = self.standing_on_platform
                if p.moving:
                    dx += p.direction * p.speed

            self.on_ground = False
            self.standing_on_platform = None

            for p in platforms:
                if self.x < p.x + p.width and self.x + self.width > p.x:
                    old_feet_bottom = (self.y - self.foot_padding)
                    new_feet_bottom = old_feet_bottom + dy
                    if old_feet_bottom <= p.y and new_feet_bottom >= p.y and self.vel_y > 0:
                        self.y = p.y + self.foot_padding
                        dy = 0
                        self.vel_y = 0
                        self.on_ground = True
                        self.jumping = False
                        self.last_platform = p
                        self.standing_on_platform = p

            # Check collision with flying enemies
            if not self.blinking or lives <= 0:
                for enemy in flying_enemies[:]:
                    if rect_collide(self.rect, enemy.rect):
                        self.take_damage()
                        particles.emit(
                            self.x + self.width // 2,
                            self.y - self.height // 2,
                            "#FF4444", count=10, spread_x=25, spread_y=25, size=5
                        )
                        enemy.destroy()
                        flying_enemies.remove(enemy)
                        break

            # Check collision with life items
            for life in life_items[:]:
                if rect_collide(self.rect, life.rect):
                    lives = min(lives + 1, 3)
                    score += 100
                    particles.emit(
                        life.x + life.width // 2,
                        life.y + life.height // 2,
                        "#FF69B4", count=8, spread_x=15, spread_y=15, size=4
                    )
                    life.destroy()
                    life_items.remove(life)
                    break

            # Check collision with power-ups
            for power_up in power_up_items[:]:
                if rect_collide(self.rect, power_up.rect):
                    self.vel_y = JUMP_STRENGTH * 2
                    score += 500
                    particles.emit(
                        power_up.x + power_up.width // 2,
                        power_up.y + power_up.height // 2,
                        "#00FF88", count=12, spread_x=20, spread_y=20, size=5
                    )
                    power_up.destroy()
                    power_up_items.remove(power_up)
                    break

            scroll = 0
            if self.y - self.height <= SCROLL_THRESH:
                target_scroll = SCROLL_THRESH - (self.y - self.height)
                scroll_smoothing = 0.8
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
            self.prev_x = x

            platform_img = get_current_platform_image()
            try:
                scale_x = max(1, platform_img.width() // self.width)
                scale_y = max(1, platform_img.height() // self.height)
                self.image = platform_img.subsample(scale_x, scale_y)
            except:
                self.image = platform_img
            self.id = canvas.create_image(self.x, self.y, image=self.image, anchor="nw")

        def update(self, scroll_amount):
            self.prev_x = self.x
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

    def get_current_platform_image():
        platform_index = min(level - 1, len(platform_imgs) - 1)
        return platform_imgs[platform_index]

    def reset_game():
        global scroll, game_over, game_paused, game_over_panel_shown, platforms, score, level, last_level_up_score
        global bg_transition_active, bg_transition_start_time, bg_old_image, bg_new_image, bg_transition_alpha
        global game_start_time, moving_platforms_count, flying_enemies, last_enemy_spawn_time, lives, life_items, keys, bg_index
        global combo_count, combo_timer, max_combo, total_jumps, enemies_dodged
        scroll = 0
        game_over, game_paused, game_over_panel_shown, score, level = False, False, False, 0, 1
        last_level_up_score = 0
        game_start_time = time.time()
        bg_transition_active = False
        bg_transition_alpha = 0
        bg_index = 0
        moving_platforms_count = 0
        last_enemy_spawn_time = 0
        lives = 0
        combo_count = 0
        combo_timer = 0
        max_combo = 0
        total_jumps = 0
        enemies_dodged = 0
        keys.clear()

        for i, bg_id in enumerate(bg_ids):
            canvas.coords(bg_id, bg_offset_x, bg_offset_y - i * bg_h)

        canvas.itemconfigure(bg_overlay_id, state="hidden")

        for p in platforms:
            p.destroy()
        platforms.clear()

        for enemy in flying_enemies:
            enemy.destroy()
        flying_enemies.clear()

        for life in life_items:
            life.destroy()
        life_items.clear()

        for power_up in power_up_items:
            power_up.destroy()
        power_up_items.clear()

        start_px = player_start_x - SCREEN_WIDTH // 10
        start_py = SCREEN_HEIGHT - SCREEN_HEIGHT // 14
        starting_platform = Platform(start_px, start_py, SCREEN_WIDTH // 5)
        platforms.append(starting_platform)

        player.set_pos(player_start_x - player.width // 2, start_py)
        player.vel_y = 0
        player.on_ground = True
        player.jumping = False
        player.last_platform = starting_platform
        player.standing_on_platform = starting_platform
        player.blinking = False
        player.damage_timer = 0
        player.facing_right = True
        player.animation_timer = 0
        canvas.itemconfig(player.id, state="normal", image=player.image_right)
        canvas.coords(player.id, player.x, player.y)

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
        min_gap = SCREEN_HEIGHT // 12 + (level - 1) * 3
        max_gap = SCREEN_HEIGHT // 8 + (level - 1) * 6
        p_y = highest.y - random.randint(min_gap, max_gap)

        if level >= 2:
            moving_chance = min(0.4 + (level - 2) * 0.1, 0.8)
            moving = random.random() < moving_chance
            if moving:
                moving_platforms_count += 1
        else:
            moving = False

        new_platform = Platform(p_x, p_y, p_w, moving)
        platforms.append(new_platform)

        if len(life_items) < 3 and random.random() < 0.3:
            life_x = p_x + random.randint(0, max(0, p_w - 30))
            life_y = p_y - 35
            life_items.append(Life(life_x, life_y))

        if len(power_up_items) < 2 and random.random() < 0.2:
            power_up_x = p_x + random.randint(0, max(0, p_w - 30))
            power_up_y = p_y - 35
            power_up_items.append(PowerUp(power_up_x, power_up_y))

    def spawn_flying_enemies():
        global last_enemy_spawn_time
        current_time = time.time()

        if level < 4:
            return

        if len(flying_enemies) >= 2:
            return

        if current_time - last_enemy_spawn_time < random.randint(5, 10):
            return

        enemy_x = random.randint(0, SCREEN_WIDTH - (SCREEN_WIDTH // 20))
        enemy_y = -SCREEN_HEIGHT // 10

        flying_enemies.append(FlyingEnemy(enemy_x, enemy_y))
        last_enemy_spawn_time = current_time

    def get_level_name(lvl):
        idx = min(lvl - 1, len(LEVEL_NAMES) - 1)
        return LEVEL_NAMES[idx]

    def show_level_up_message():
        level_name = get_level_name(level)
        level_up_text = canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 - 20,
                                            text=f"LEVEL {level}!",
                                            font=("Lucida Sans", 28, "bold"),
                                            fill="#FFD700")
        level_name_text = canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2 + 15,
                                              text=level_name,
                                              font=("Lucida Sans", 16),
                                              fill="#87CEEB")
        root.after(2000, lambda: (canvas.delete(level_up_text), canvas.delete(level_name_text)))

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

        if progress < 0.5:
            bg_transition_alpha = 4 * progress * progress * progress
        else:
            bg_transition_alpha = 1 - ((-2 * progress + 2) ** 3) / 2

        if progress >= 1.0:
            for bg_id in bg_ids:
                canvas.itemconfigure(bg_id, image=bg_new_image)
            canvas.itemconfigure(bg_overlay_id, state="hidden")
            bg_transition_active = False
            bg_transition_alpha = 0

    def update_background_scroll(scroll_amount):
        """Scroll the two cover-scaled background images seamlessly."""
        if scroll_amount == 0:
            return
        for bg_id in bg_ids:
            x, y = canvas.coords(bg_id)
            new_y = y + scroll_amount
            canvas.coords(bg_id, x, new_y)

        # Recycle backgrounds when they scroll fully off-screen
        # bg_ids[0] is the visible one, bg_ids[1] is the one above it
        y0 = canvas.coords(bg_ids[0])[1]
        y1 = canvas.coords(bg_ids[1])[1]

        if y0 >= bg_h:
            # bg0 scrolled below the window — move it above bg1
            canvas.coords(bg_ids[0], bg_offset_x, y1 - bg_h)
        elif y1 >= bg_h:
            # bg1 scrolled below the window — move it above bg0
            canvas.coords(bg_ids[1], bg_offset_x, y0 - bg_h)

        # If player moves upward and a bg appears above the window, move it below
        if y0 <= -bg_h:
            canvas.coords(bg_ids[0], bg_offset_x, y1 + bg_h)
        if y1 <= -bg_h:
            canvas.coords(bg_ids[1], bg_offset_x, y0 + bg_h)

    def check_level_up():
        global level, last_level_up_score, score
        if level < max_level:
            threshold = LEVEL_THRESHOLDS[level]
            if score >= threshold and score > last_level_up_score:
                level += 1
                last_level_up_score = score
                show_level_up_message()
                update_all_platform_images()

    def show_game_over_panel():
        global high_score

        if score > high_score:
            high_score = score
            save_high_score(high_score)

        # Save to leaderboard
        add_to_leaderboard(player_name, score, level, selected_character)

        play_time = int(time.time() - game_start_time)
        minutes = play_time // 60
        seconds = play_time % 60

        canvas.create_rectangle(0, 0, SCREEN_WIDTH, SCREEN_HEIGHT,
                                fill="black", stipple="gray50", tags="game_over")

        panel_width = 400
        panel_height = 500
        panel_x = SCREEN_WIDTH // 2 - panel_width // 2
        panel_y = SCREEN_HEIGHT // 2 - panel_height // 2

        canvas.create_rectangle(panel_x, panel_y, panel_x + panel_width, panel_y + panel_height,
                                fill="#2a2a3e", outline="#4a4a6e", width=3, tags="game_over")

        # Title
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 40,
                           text="GAME OVER", font=("Arial", 36, "bold"),
                           fill="#ff4444", tags="game_over")

        canvas.create_line(panel_x + 40, panel_y + 70, panel_x + panel_width - 40, panel_y + 70,
                           fill="#4a4a6e", width=2, tags="game_over")

        # Score
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 100,
                           text="SCORE", font=("Arial", 12, "bold"),
                           fill="#888", tags="game_over")
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 125,
                           text=f"{score}", font=("Arial", 32, "bold"),
                           fill="white", tags="game_over")

        # High Score
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 165,
                           text="HIGHEST SCORE", font=("Arial", 12, "bold"),
                           fill="#888", tags="game_over")
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 190,
                           text=f"{high_score}", font=("Arial", 28, "bold"),
                           fill="#FFD700", tags="game_over")

        canvas.create_line(panel_x + 40, panel_y + 215, panel_x + panel_width - 40, panel_y + 215,
                           fill="#4a4a6e", width=2, tags="game_over")

        # Stats
        level_name = get_level_name(level)
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 240,
                           text=f"Level: {level} - {level_name}", font=("Arial", 11),
                           fill="#aaaaaa", tags="game_over")
        canvas.create_text(SCREEN_WIDTH // 2, panel_y + 260,
                           text=f"Play Time: {minutes}m {seconds}s | Jumps: {total_jumps}",
                           font=("Arial", 11), fill="#aaaaaa", tags="game_over")

        if score >= high_score and score > 0:
            canvas.create_text(SCREEN_WIDTH // 2, panel_y + 285,
                               text="NEW HIGH SCORE!", font=("Arial", 14, "bold"),
                               fill="#FFD700", tags="game_over")

        canvas.create_line(panel_x + 40, panel_y + 305, panel_x + panel_width - 40, panel_y + 305,
                           fill="#4a4a6e", width=2, tags="game_over")

        # Buttons
        button_frame = tk.Frame(root, bg="#2a2a3e")
        button_frame.place(x=panel_x + 50, y=panel_y + 315, width=panel_width - 100, height=175)

        play_again_btn = tk.Button(button_frame, text="PLAY AGAIN",
                                    font=("Arial", 13, "bold"),
                                    bg="#4CAF50", fg="white",
                                    activebackground="#45a049",
                                    relief="flat", bd=0,
                                    cursor="hand2",
                                    command=lambda: restart_from_game_over(button_frame))
        play_again_btn.pack(fill="x", pady=4)

        leaderboard_btn = tk.Button(button_frame, text="LEADERBOARD",
                                     font=("Arial", 13, "bold"),
                                     bg="#FF9800", fg="white",
                                     activebackground="#E65100",
                                     relief="flat", bd=0,
                                     cursor="hand2",
                                     command=lambda: show_leaderboard_screen(button_frame))
        leaderboard_btn.pack(fill="x", pady=4)

        menu_btn = tk.Button(button_frame, text="BACK TO MENU",
                              font=("Arial", 13, "bold"),
                              bg="#2196F3", fg="white",
                              activebackground="#1976D2",
                              relief="flat", bd=0,
                              cursor="hand2",
                              command=lambda: go_back_to_menu())
        menu_btn.pack(fill="x", pady=4)

        exit_btn = tk.Button(button_frame, text="EXIT",
                             font=("Arial", 13, "bold"),
                             bg="#f44336", fg="white",
                             activebackground="#da190b",
                             relief="flat", bd=0,
                             cursor="hand2",
                             command=exit_game)
        exit_btn.pack(fill="x", pady=4)

    def show_leaderboard_screen(back_from_panel=None):
        if back_from_panel:
            canvas.delete("game_over")
            back_from_panel.destroy()

        canvas.delete("leaderboard")
        canvas.delete("game_over")

        canvas.create_rectangle(0, 0, SCREEN_WIDTH, SCREEN_HEIGHT,
                                fill="#0a0a2e", tags="leaderboard")

        canvas.create_text(SCREEN_WIDTH // 2, 40,
                           text="LEADERBOARD", font=("Arial", 32, "bold"),
                           fill="#FFD700", tags="leaderboard")

        canvas.create_line(40, 70, SCREEN_WIDTH - 40, 70,
                           fill="#4a4a6e", width=2, tags="leaderboard")

        entries = get_leaderboard()

        if not entries:
            canvas.create_text(SCREEN_WIDTH // 2, SCREEN_HEIGHT // 2,
                               text="No scores yet!", font=("Arial", 18),
                               fill="#888", tags="leaderboard")
        else:
            # Header
            canvas.create_text(50, 95, text="RANK", font=("Arial", 11, "bold"),
                               fill="#888", anchor="w", tags="leaderboard")
            canvas.create_text(110, 95, text="NAME", font=("Arial", 11, "bold"),
                               fill="#888", anchor="w", tags="leaderboard")
            canvas.create_text(300, 95, text="SCORE", font=("Arial", 11, "bold"),
                               fill="#888", anchor="w", tags="leaderboard")
            canvas.create_text(420, 95, text="LEVEL", font=("Arial", 11, "bold"),
                               fill="#888", anchor="w", tags="leaderboard")
            canvas.create_text(530, 95, text="DATE", font=("Arial", 11, "bold"),
                               fill="#888", anchor="w", tags="leaderboard")

            y_pos = 120
            for i, entry in enumerate(entries[:10]):
                rank_colors = ["#FFD700", "#C0C0C0", "#CD7F32"]
                name_color = rank_colors[i] if i < 3 else "#ffffff"
                bg_color = "#1a1a3e" if i % 2 == 0 else "#0a0a2e"

                canvas.create_rectangle(40, y_pos - 5, SCREEN_WIDTH - 40, y_pos + 25,
                                         fill=bg_color, tags="leaderboard")

                rank_text = f"#{i + 1}"
                if i == 0:
                    rank_text = "#1"
                elif i == 1:
                    rank_text = "#2"
                elif i == 2:
                    rank_text = "#3"

                canvas.create_text(50, y_pos + 10, text=rank_text,
                                   font=("Arial", 12, "bold"),
                                   fill=rank_colors[i] if i < 3 else "#888",
                                   anchor="w", tags="leaderboard")
                canvas.create_text(110, y_pos + 10, text=entry.get("name", "???"),
                                   font=("Arial", 12, "bold"),
                                   fill=name_color, anchor="w", tags="leaderboard")
                canvas.create_text(300, y_pos + 10, text=str(entry.get("score", 0)),
                                   font=("Arial", 12, "bold"),
                                   fill="#00FF88", anchor="w", tags="leaderboard")
                canvas.create_text(420, y_pos + 10, text=f"Lv.{entry.get('level', 1)}",
                                   font=("Arial", 12),
                                   fill="#87CEEB", anchor="w", tags="leaderboard")
                canvas.create_text(530, y_pos + 10, text=entry.get("date", ""),
                                   font=("Arial", 10),
                                   fill="#666", anchor="w", tags="leaderboard")
                y_pos += 35

        # Back button
        lb_back_btn = tk.Button(root, text="BACK TO MENU",
                                 font=("Arial", 14, "bold"),
                                 bg="#2196F3", fg="white",
                                 activebackground="#1976D2",
                                 relief="flat", bd=0,
                                 cursor="hand2",
                                 tags="lb_button",
                                 command=lambda: (canvas.delete("leaderboard"), lb_back_btn.destroy(), go_back_to_menu()))
        lb_back_btn.place(x=SCREEN_WIDTH // 2 - 100, y=SCREEN_HEIGHT - 70, width=200, height=40)

    def restart_from_game_over(button_frame):
        global game_over
        canvas.delete("game_over")
        button_frame.destroy()
        particles.clear()
        reset_game()
        game_over = False

    # Score & Level display
    score_text = canvas.create_text(10, 10, text="Score: 0", font=("Arial", 16, "bold"),
                                   fill="white", anchor="nw")
    level_text = canvas.create_text(10, 35, text="Level: 1 - Bikini Bottom", font=("Arial", 12, "bold"),
                                   fill="white", anchor="nw")

    # Combo display
    combo_text_id = canvas.create_text(SCREEN_WIDTH // 2, 30, text="", font=("Arial", 12, "bold"),
                                       fill="#FFD700", anchor="n")

    # Lives display
    lives_display = []
    for i in range(3):
        x_pos = 10 + (i * 30)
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
    player.standing_on_platform = platforms[0]
    pause_menu_frame = None
    game_start_time = time.time()

    # MAIN LOOP
    def game_loop():
        global scroll, game_over, game_over_panel_shown, score, high_score
        if not game_over and not game_paused:
            check_level_up()
            update_bg_transition()

            scroll = player.move()
            update_background_scroll(scroll)
            spawn_platforms()
            spawn_flying_enemies()

            for p in platforms[:]:
                p.update(scroll)
                if p.y > SCREEN_HEIGHT:
                    p.destroy()
                    platforms.remove(p)

            canvas.tag_raise(player.id)

            for enemy in flying_enemies[:]:
                enemy.update(scroll)
                if enemy.y > SCREEN_HEIGHT:
                    enemy.destroy()
                    flying_enemies.remove(enemy)

            for life in life_items[:]:
                life.update(scroll)
                if life.y > SCREEN_HEIGHT:
                    life.destroy()
                    life_items.remove(life)

            for power_up in power_up_items[:]:
                power_up.update(scroll)
                if power_up.y > SCREEN_HEIGHT:
                    power_up.destroy()
                    power_up_items.remove(power_up)

            particles.update()

            canvas.itemconfig(score_text, text=f"Score: {score}")
            level_name = get_level_name(level)
            canvas.itemconfig(level_text, text=f"Level: {level} - {level_name}")

            if combo_count >= 2:
                canvas.itemconfig(combo_text_id, text=f"{combo_count}x Combo")
            else:
                canvas.itemconfig(combo_text_id, text="")

            for i in range(3):
                if i < lives:
                    canvas.itemconfig(lives_display[i], image=life_img_small)
                else:
                    canvas.itemconfig(lives_display[i], image=empty_life_img)

            if player.y - player.height > SCREEN_HEIGHT:
                if lives > 0:
                    player.take_damage()
                else:
                    if score > high_score:
                        high_score = score
                        save_high_score(high_score)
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
