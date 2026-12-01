import pygame
import sys
import subprocess
import math
import random
import time
import json
import os

# Initialize Pygame
pygame.init()

# Screen dimensions
WIDTH, HEIGHT = 800, 700
screen = pygame.display.set_mode((WIDTH, HEIGHT))
pygame.display.set_caption("Jumpy Game - Main Menu")

# Enhanced color palette
BACKGROUND_TOP = (255, 94, 77)    # Vibrant orange-red
BACKGROUND_BOTTOM = (255, 206, 84) # Warm yellow
BUTTON_PRIMARY =  (30, 144, 255)   # Steel blue
BUTTON_HOVER = (255, 165, 0)       # Vibrant orange
BUTTON_ACCENT = (46, 204, 113)     # Emerald green
TEXT_PRIMARY = (255, 255, 255)      # White
TEXT_SHADOW = (30, 30, 30)          # Dark gray
HIGHLIGHT_GOLD = (255, 215, 0)      # Gold
PARTICLE_COLORS = [(255, 255, 255), (255, 215, 0), (255, 165, 0), (70, 130, 180)]

# Initialize Mixer
pygame.mixer.init()

# Load and play background music
try:
    pygame.mixer.music.load("SpongeBob SquarePants_ Closing Theme Song (INCOMPLETE).mp3")
    pygame.mixer.music.set_volume(0.4)
    pygame.mixer.music.play(-1)  # loop forever
except:
    print("Warning: Could not load background music")

# Load sound effects
try:
    click_sound = pygame.mixer.Sound("click.wav")
    select_sound = pygame.mixer.Sound("select.wav")
except:
    click_sound = None
    select_sound = None
    print("Warning: Could not load sound effects")

# Fonts
try:
    title_font = pygame.font.SysFont('Arial Rounded MT Bold', 80, bold=True)
    button_font = pygame.font.SysFont('Arial Rounded MT Bold', 36)
    instruction_font = pygame.font.SysFont('Arial Rounded MT Bold', 28)
    character_font = pygame.font.SysFont('Arial Rounded MT Bold', 24)
except:
    title_font = pygame.font.SysFont('Arial', 80, bold=True)
    button_font = pygame.font.SysFont('Arial', 36)
    instruction_font = pygame.font.SysFont('Arial', 28)
    character_font = pygame.font.SysFont('Arial', 24)

# Load background image from local file
try:
    background_image = pygame.image.load("HAHAHAHAHAHAH.png")
    background_image = pygame.transform.scale(background_image, (WIDTH, HEIGHT))
    print("Background image loaded successfully!")
except pygame.error as e:
    print(f"Error loading background image: {e}")
    print("Using gradient background instead.")
    background_image = None

# Button properties
button_width = 320
button_height = 70
button_margin = 25
button_x = (WIDTH - button_width) // 2

# Calculate button positions for main menu
start_y = 200
how_to_play_y = start_y + button_height + button_margin
options_y = how_to_play_y + button_height + button_margin
leaderboard_y = options_y + button_height + button_margin
exit_y = leaderboard_y + button_height + button_margin

# Create button rectangles for main menu
start_button = pygame.Rect(button_x, start_y, button_width, button_height)
how_to_play_button = pygame.Rect(button_x, how_to_play_y, button_width, button_height)
options_button = pygame.Rect(button_x, options_y, button_width, button_height)
leaderboard_button = pygame.Rect(button_x, leaderboard_y, button_width, button_height)
exit_button = pygame.Rect(button_x, exit_y, button_width, button_height)

# Create back button for instructions screen
back_button = pygame.Rect(button_x, HEIGHT - 100, button_width, button_height)

# Create mute button for main menu
mute_button_size = 50
mute_button = pygame.Rect(WIDTH - mute_button_size - 20, 20, mute_button_size, mute_button_size)

# Game states
STATE_MENU = 0
STATE_HOW_TO_PLAY = 1
STATE_OPTIONS = 2
STATE_LEADERBOARD = 3

# Current game state
current_state = STATE_MENU

# Character selection
selected_character = "spongebob"

# Music control
music_muted = False

# Character images
character_images = {}
try:
    character_images["spongebob"] = pygame.image.load("Character_Spongebob.png")
    character_images["patrick"] = pygame.image.load("Patrick2.png")
    character_images["squidward"] = pygame.image.load("Squidward2.png")
except pygame.error as e:
    print(f"Error loading character images: {e}")
    # Fallback to colored rectangles if images fail to load
    for char in ["spongebob", "patrick", "squidward"]:
        character_images[char] = None

# Character image areas (clickable images instead of buttons)
image_size = 150
image_margin = 40
total_width = 3 * image_size + 2 * image_margin
start_x = (WIDTH - total_width) // 2

spongebob_rect = pygame.Rect(start_x, 300, image_size, image_size)
patrick_rect = pygame.Rect(start_x + image_size + image_margin, 300, image_size, image_size)
squidward_rect = pygame.Rect(start_x + 2 * (image_size + image_margin), 300, image_size, image_size)

# Animation variables
pulse_time = 0
particles = []
bubbles = []
stars = []
clouds = []
button_animations = {}

# Initialize clouds for background
for _ in range(5):
    clouds.append({
        'x': random.randint(0, WIDTH),
        'y': random.randint(50, 200),
        'size': random.randint(40, 80),
        'speed': random.uniform(0.2, 0.8)
    })

# Particle class for visual effects
class Particle:
    def __init__(self, x, y, color, particle_type="star"):
        self.x = x
        self.y = y
        self.color = color
        self.size = random.randint(2, 5)
        self.speed_x = random.uniform(-1, 1)
        self.speed_y = random.uniform(-2, -0.5)
        self.lifetime = random.randint(30, 60)
        self.type = particle_type
        
    def update(self):
        self.x += self.speed_x
        self.y += self.speed_y
        self.lifetime -= 1
        self.size = max(1, self.size - 0.05)
        
    def draw(self, surface):
        if self.lifetime > 0:
            if self.type == "star":
                # Draw a star shape
                points = []
                for i in range(5):
                    angle = math.pi * 2 * i / 5 - math.pi / 2
                    outer_x = self.x + self.size * math.cos(angle)
                    outer_y = self.y + self.size * math.sin(angle)
                    points.append((outer_x, outer_y))
                    
                    angle = math.pi * 2 * (i + 0.5) / 5 - math.pi / 2
                    inner_x = self.x + self.size * 0.5 * math.cos(angle)
                    inner_y = self.y + self.size * 0.5 * math.sin(angle)
                    points.append((inner_x, inner_y))
                
                pygame.draw.polygon(surface, self.color, points)
            else:
                pygame.draw.circle(surface, self.color, (int(self.x), int(self.y)), int(self.size))

class Bubble:
    def __init__(self):
        self.x = random.randint(0, WIDTH)
        self.y = HEIGHT + 20
        self.size = random.randint(5, 15)
        self.speed = random.uniform(1, 3)
        self.wobble = random.uniform(0, math.pi * 2)
        self.wobble_speed = random.uniform(0.05, 0.1)
        self.alpha = random.randint(100, 200)
        
    def update(self):
        self.y -= self.speed
        self.wobble += self.wobble_speed
        self.x += math.sin(self.wobble) * 0.5
        
    def draw(self, surface):
        # Create a transparent surface for the bubble
        bubble_surface = pygame.Surface((self.size * 2, self.size * 2), pygame.SRCALPHA)
        pygame.draw.circle(bubble_surface, (255, 255, 255, self.alpha), 
                          (self.size, self.size), self.size)
        pygame.draw.circle(bubble_surface, (255, 255, 255, self.alpha // 2), 
                          (self.size, self.size), self.size, 1)
        surface.blit(bubble_surface, (self.x - self.size, self.y - self.size))

class Star:
    def __init__(self):
        self.x = random.randint(0, WIDTH)
        self.y = random.randint(0, HEIGHT // 2)
        self.size = random.randint(1, 3)
        self.brightness = random.randint(150, 255)
        self.twinkle_speed = random.uniform(0.01, 0.05)
        self.twinkle_phase = random.uniform(0, math.pi * 2)
        
    def update(self):
        self.twinkle_phase += self.twinkle_speed
        
    def draw(self, surface):
        brightness = int(self.brightness * (0.7 + 0.3 * math.sin(self.twinkle_phase)))
        color = (brightness, brightness, brightness)
        pygame.draw.circle(surface, color, (int(self.x), int(self.y)), self.size)

def toggle_music():
    """Toggle background music on/off"""
    global music_muted
    music_muted = not music_muted
    if music_muted:
        pygame.mixer.music.pause()
    else:
        pygame.mixer.music.unpause()
    if click_sound:
        click_sound.play()

def launch_game():
    """Launch the main Tkinter game"""
    try:
        # Launch the JumpyGame.py script with selected character
        subprocess.Popen([sys.executable, "JumpyGame.py", selected_character])
        pygame.quit()
        sys.exit()
    except Exception as e:
        print(f"Error launching game: {e}")

def draw_gradient_background():
    """Draw a gradient background that shifts colors over time"""
    global pulse_time
    
    # Create a time-based color shift
    time_factor = math.sin(pulse_time * 0.2) * 0.2 + 0.8
    
    # Calculate shifted colors
    top_color = (
        int(BACKGROUND_TOP[0] * time_factor),
        int(BACKGROUND_TOP[1] * time_factor),
        int(BACKGROUND_TOP[2])
    )
    
    bottom_color = (
        int(BACKGROUND_BOTTOM[0]),
        int(BACKGROUND_BOTTOM[1] * time_factor),
        int(BACKGROUND_BOTTOM[2] * time_factor)
    )
    
    # Draw gradient
    for y in range(HEIGHT):
        ratio = y / HEIGHT
        r = int(top_color[0] * (1 - ratio) + bottom_color[0] * ratio)
        g = int(top_color[1] * (1 - ratio) + bottom_color[1] * ratio)
        b = int(top_color[2] * (1 - ratio) + bottom_color[2] * ratio)
        pygame.draw.line(screen, (r, g, b), (0, y), (WIDTH, y))

def draw_clouds():
    """Draw animated clouds in the background"""
    for cloud in clouds:
        # Update cloud position
        cloud['x'] += cloud['speed']
        if cloud['x'] > WIDTH + cloud['size']:
            cloud['x'] = -cloud['size']
            cloud['y'] = random.randint(50, 200)
        
        # Draw cloud
        cloud_surface = pygame.Surface((cloud['size'] * 3, cloud['size'] * 1.5), pygame.SRCALPHA)
        pygame.draw.ellipse(cloud_surface, (255, 255, 255, 180), 
                           (0, 0, cloud['size'] * 3, cloud['size'] * 1.5))
        pygame.draw.ellipse(cloud_surface, (255, 255, 255, 180), 
                           (cloud['size'] * 0.5, -cloud['size'] * 0.3, cloud['size'] * 2, cloud['size'] * 1.2))
        pygame.draw.ellipse(cloud_surface, (255, 255, 255, 180), 
                           (cloud['size'], -cloud['size'] * 0.5, cloud['size'] * 1.5, cloud['size'] * 1.5))
        
        screen.blit(cloud_surface, (cloud['x'] - cloud['size'] * 1.5, cloud['y'] - cloud['size'] * 0.75))

def draw_animated_button(surface, rect, color, hover_color, border_color, text, text_color, font, hover=False, animation_offset=0):
    """Draw an animated button with hover effect"""
    # Calculate button position with animation
    animated_rect = rect.copy()
    if hover:
        animated_rect.y -= animation_offset
    
    # Draw button shadow
    shadow_rect = animated_rect.copy()
    shadow_rect.x += 5
    shadow_rect.y += 5
    pygame.draw.rect(surface, (0, 0, 0, 50), shadow_rect, border_radius=15)
    
    # Draw button with gradient
    for i in range(animated_rect.height):
        ratio = i / animated_rect.height
        if hover:
            r = int(hover_color[0] * (1 - ratio * 0.3))
            g = int(hover_color[1] * (1 - ratio * 0.3))
            b = int(hover_color[2] * (1 - ratio * 0.3))
        else:
            r = int(color[0] * (1 - ratio * 0.3))
            g = int(color[1] * (1 - ratio * 0.3))
            b = int(color[2] * (1 - ratio * 0.3))
        pygame.draw.line(surface, (r, g, b), 
                       (animated_rect.left, animated_rect.top + i), 
                       (animated_rect.right, animated_rect.top + i))
    
    # Draw border
    pygame.draw.rect(surface, border_color, animated_rect, width=3, border_radius=15)
    
    # Draw highlight effect if hovered
    if hover:
        highlight_rect = animated_rect.inflate(6, 6)
        pygame.draw.rect(surface, HIGHLIGHT_GOLD, highlight_rect, width=2, border_radius=17)
    
    # Draw text with shadow
    text_surface = font.render(text, True, text_color)
    text_rect = text_surface.get_rect(center=animated_rect.center)
    
    # Draw shadow
    shadow_surface = font.render(text, True, TEXT_SHADOW)
    shadow_rect = shadow_surface.get_rect(center=(animated_rect.centerx + 2, animated_rect.centery + 2))
    surface.blit(shadow_surface, shadow_rect)
    
    # Draw text
    surface.blit(text_surface, text_rect)

def draw_menu():
    """Draw the main menu screen"""
    global pulse_time, particles, button_animations
    
    # Update animation time
    pulse_time += 0.05
    
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        draw_gradient_background()
    
    # Draw clouds
    draw_clouds()
    
    # Draw stars
    for star in stars:
        star.update()
        star.draw(screen)
    
    # Draw animated title with pulsing effect
    title_scale = 1.0 + 0.05 * math.sin(pulse_time)
    title_text = title_font.render("JUMPY GAME", True, TEXT_PRIMARY)
    scaled_title = pygame.transform.scale(title_text, 
                                         (int(title_text.get_width() * title_scale), 
                                          int(title_text.get_height() * title_scale)))
    title_rect = scaled_title.get_rect(center=(WIDTH // 2, 80))
    
    # Add glow effect to title
    for i in range(3):
        glow_surface = title_font.render("JUMPY GAME", True, HIGHLIGHT_GOLD)
        glow_surface.set_alpha(100 - i * 30)
        scaled_glow = pygame.transform.scale(glow_surface, 
                                           (int(glow_surface.get_width() * (title_scale + 0.1 * i)), 
                                            int(glow_surface.get_height() * (title_scale + 0.1 * i))))
        glow_rect = scaled_glow.get_rect(center=(WIDTH // 2, 80))
        screen.blit(scaled_glow, glow_rect)
    
    # Draw title shadow
    shadow_surface = title_font.render("JUMPY GAME", True, TEXT_SHADOW)
    scaled_shadow = pygame.transform.scale(shadow_surface, 
                                         (int(shadow_surface.get_width() * title_scale), 
                                          int(shadow_surface.get_height() * title_scale)))
    shadow_rect = scaled_shadow.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(scaled_shadow, shadow_rect)
    
    # Draw title
    screen.blit(scaled_title, title_rect)
    
    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()
    
    # Update button animations
    for button_name, anim_data in button_animations.items():
        if anim_data['hover'] and anim_data['offset'] < 10:
            anim_data['offset'] += 1
        elif not anim_data['hover'] and anim_data['offset'] > 0:
            anim_data['offset'] -= 1
    
    # Draw Start button
    start_hover = start_button.collidepoint(mouse_pos)
    button_animations['start'] = {'hover': start_hover, 'offset': button_animations.get('start', {}).get('offset', 0)}
    draw_animated_button(screen, start_button, BUTTON_PRIMARY, 
                        BUTTON_HOVER, BUTTON_ACCENT, "START GAME", TEXT_PRIMARY, 
                        button_font, start_hover, button_animations['start']['offset'])
    
    # Draw How to Play button
    how_to_play_hover = how_to_play_button.collidepoint(mouse_pos)
    button_animations['how_to_play'] = {'hover': how_to_play_hover, 'offset': button_animations.get('how_to_play', {}).get('offset', 0)}
    draw_animated_button(screen, how_to_play_button, BUTTON_PRIMARY, 
                        BUTTON_HOVER, BUTTON_ACCENT, "HOW TO PLAY", TEXT_PRIMARY, 
                        button_font, how_to_play_hover, button_animations['how_to_play']['offset'])
    
    # Draw Options button
    options_hover = options_button.collidepoint(mouse_pos)
    button_animations['options'] = {'hover': options_hover, 'offset': button_animations.get('options', {}).get('offset', 0)}
    draw_animated_button(screen, options_button, BUTTON_PRIMARY,
                        BUTTON_HOVER, BUTTON_ACCENT, "CHARACTERS", TEXT_PRIMARY,
                        button_font, options_hover, button_animations['options']['offset'])

    # Draw Leaderboard button
    leaderboard_hover = leaderboard_button.collidepoint(mouse_pos)
    button_animations['leaderboard'] = {'hover': leaderboard_hover, 'offset': button_animations.get('leaderboard', {}).get('offset', 0)}
    draw_animated_button(screen, leaderboard_button, BUTTON_PRIMARY,
                        (255, 152, 0), BUTTON_ACCENT, "LEADERBOARD", TEXT_PRIMARY,
                        button_font, leaderboard_hover, button_animations['leaderboard']['offset'])
    
    # Draw Exit button
    exit_hover = exit_button.collidepoint(mouse_pos)
    button_animations['exit'] = {'hover': exit_hover, 'offset': button_animations.get('exit', {}).get('offset', 0)}
    draw_animated_button(screen, exit_button, BUTTON_PRIMARY, 
                        BUTTON_HOVER, BUTTON_ACCENT, "EXIT GAME", TEXT_PRIMARY, 
                        button_font, exit_hover, button_animations['exit']['offset'])

    # Draw Mute button
    mute_hover = mute_button.collidepoint(mouse_pos)
    mute_color = BUTTON_HOVER if mute_hover else BUTTON_PRIMARY
    pygame.draw.rect(screen, mute_color, mute_button, border_radius=10)
    pygame.draw.rect(screen, BUTTON_ACCENT, mute_button, 2, border_radius=10)
    
    # Draw speaker icon (simple representation)
    if music_muted:
        # Draw X for muted
        pygame.draw.line(screen, TEXT_PRIMARY, (mute_button.left + 10, mute_button.top + 10),  
                        (mute_button.right - 10, mute_button.bottom - 10), 3)
        pygame.draw.line(screen, TEXT_PRIMARY, (mute_button.right - 10, mute_button.top + 10),
                        (mute_button.left + 10, mute_button.bottom - 10), 3)
    else:
        # Draw speaker symbol
        pygame.draw.polygon(screen, TEXT_PRIMARY, [(mute_button.left + 15, mute_button.top + 15),
                                           (mute_button.left + 15, mute_button.bottom - 15),
                                           (mute_button.left + 25, mute_button.bottom - 20),
                                           (mute_button.left + 25, mute_button.top + 20)])
        # Sound waves
        pygame.draw.arc(screen, TEXT_PRIMARY, (mute_button.left + 25, mute_button.top + 10, 15, 30), -1.57, 1.57, 2)
        pygame.draw.arc(screen, TEXT_PRIMARY, (mute_button.left + 30, mute_button.top + 5, 15, 40), -1.57, 1.57, 2)
    
    # Create particles for visual effect
    if random.random() < 0.2:
        particles.append(Particle(random.randint(50, WIDTH-50), HEIGHT, random.choice(PARTICLE_COLORS), "star"))
    
    # Create bubbles
    if random.random() < 0.05:
        bubbles.append(Bubble())
    
    # Update and draw particles
    for particle in particles[:]:
        particle.update()
        particle.draw(screen)
        if particle.lifetime <= 0:
            particles.remove(particle)
    
    # Update and draw bubbles
    for bubble in bubbles[:]:
        bubble.update()
        bubble.draw(screen)
        if bubble.y < -20:
            bubbles.remove(bubble)

def draw_how_to_play():
    """Draw the how to play instructions screen"""
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        draw_gradient_background()
    
    # Draw clouds
    draw_clouds()
    
    # Draw stars
    for star in stars:
        star.update()
        star.draw(screen)
    
    # Draw title with animation
    title_scale = 1.0 + 0.03 * math.sin(pulse_time)
    title_text = title_font.render("HOW TO PLAY", True, TEXT_PRIMARY)
    scaled_title = pygame.transform.scale(title_text, 
                                         (int(title_text.get_width() * title_scale), 
                                          int(title_text.get_height() * title_scale)))
    title_rect = scaled_title.get_rect(center=(WIDTH // 2, 80))
    
    # Add glow effect to title
    for i in range(2):
        glow_surface = title_font.render("HOW TO PLAY", True, HIGHLIGHT_GOLD)
        glow_surface.set_alpha(80 - i * 30)
        scaled_glow = pygame.transform.scale(glow_surface, 
                                           (int(glow_surface.get_width() * (title_scale + 0.05 * i)), 
                                            int(glow_surface.get_height() * (title_scale + 0.05 * i))))
        glow_rect = scaled_glow.get_rect(center=(WIDTH // 2, 80))
        screen.blit(scaled_glow, glow_rect)
    
    # Draw title shadow
    shadow_surface = title_font.render("HOW TO PLAY", True, TEXT_SHADOW)
    scaled_shadow = pygame.transform.scale(shadow_surface, 
                                         (int(shadow_surface.get_width() * title_scale), 
                                          int(shadow_surface.get_height() * title_scale)))
    shadow_rect = scaled_shadow.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(scaled_shadow, shadow_rect)
    
    # Draw title
    screen.blit(scaled_title, title_rect)
    
    # Draw instructions with better styling
    instructions = [
        "Press SPACE to jump",
        "Press LEFT ARROW to move left",
        "Press RIGHT ARROW to move right",
        "Avoid falling off the screen",
        "Land on platforms to survive longer"
    ]

    # Add a semi-transparent background panel for instructions
    panel_width = 600
    panel_height = len(instructions) * 60 + 40
    panel_x = (WIDTH - panel_width) // 2
    panel_y = 180
    panel_rect = pygame.Rect(panel_x, panel_y, panel_width, panel_height)
    
    # Draw panel with gradient
    for i in range(panel_height):
        ratio = i / panel_height
        r = int(0 * (1 - ratio) + 30 * ratio)
        g = int(0 * (1 - ratio) + 30 * ratio)
        b = int(0 * (1 - ratio) + 50 * ratio)
        pygame.draw.line(screen, (r, g, b), (panel_rect.left, panel_rect.top + i), (panel_rect.right, panel_rect.top + i))
    
    pygame.draw.rect(screen, BUTTON_ACCENT, panel_rect, 4, border_radius=20)

    y_pos = 220
    for instruction in instructions:
        inst_text = instruction_font.render(instruction, True, TEXT_PRIMARY)
        inst_rect = inst_text.get_rect(center=(WIDTH // 2, y_pos))
        # Add shadow for better visibility
        shadow_inst = instruction_font.render(instruction, True, TEXT_SHADOW)
        shadow_rect = shadow_inst.get_rect(center=(WIDTH // 2 + 2, y_pos + 2))
        screen.blit(shadow_inst, shadow_rect)
        screen.blit(inst_text, inst_rect)
        y_pos += 60
    
    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()
    
    # Draw Back button with shadow
    back_hover = back_button.collidepoint(mouse_pos)
    draw_animated_button(screen, back_button, BUTTON_PRIMARY, 
                        BUTTON_HOVER, BUTTON_ACCENT, "BACK TO MENU", TEXT_PRIMARY, 
                        button_font, back_hover)

def draw_options():
    """Draw the options screen"""
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        draw_gradient_background()
    
    # Draw clouds
    draw_clouds()
    
    # Draw stars
    for star in stars:
        star.update()
        star.draw(screen)
    
    # Draw title with animation
    title_scale = 1.0 + 0.03 * math.sin(pulse_time)
    title_text = title_font.render("SELECT CHARACTER", True, TEXT_PRIMARY)
    scaled_title = pygame.transform.scale(title_text, 
                                         (int(title_text.get_width() * title_scale), 
                                          int(title_text.get_height() * title_scale)))
    title_rect = scaled_title.get_rect(center=(WIDTH // 2, 80))
    
    # Add glow effect to title
    for i in range(2):
        glow_surface = title_font.render("SELECT CHARACTER", True, HIGHLIGHT_GOLD)
        glow_surface.set_alpha(80 - i * 30)
        scaled_glow = pygame.transform.scale(glow_surface, 
                                           (int(glow_surface.get_width() * (title_scale + 0.05 * i)), 
                                            int(glow_surface.get_height() * (title_scale + 0.05 * i))))
        glow_rect = scaled_glow.get_rect(center=(WIDTH // 2, 80))
        screen.blit(scaled_glow, glow_rect)
    
    # Draw title shadow
    shadow_surface = title_font.render("SELECT CHARACTER", True, TEXT_SHADOW)
    scaled_shadow = pygame.transform.scale(shadow_surface, 
                                         (int(shadow_surface.get_width() * title_scale), 
                                          int(shadow_surface.get_height() * title_scale)))
    shadow_rect = scaled_shadow.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(scaled_shadow, shadow_rect)
    
    # Draw title
    screen.blit(scaled_title, title_rect)

    # Draw character selection
    char_text = instruction_font.render("Choose your character:", True, TEXT_PRIMARY)
    char_rect = char_text.get_rect(center=(WIDTH // 2, 200))
    shadow_char = instruction_font.render("Choose your character:", True, TEXT_SHADOW)
    shadow_char_rect = shadow_char.get_rect(center=(WIDTH // 2 + 2, 202))
    screen.blit(shadow_char, shadow_char_rect)
    screen.blit(char_text, char_rect)

    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()

    # Draw Spongebob image
    if character_images["spongebob"]:
        img = pygame.transform.scale(character_images["spongebob"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(spongebob_rect.x + 5, spongebob_rect.y + 5, image_size, image_size)
        pygame.draw.rect(screen, (0, 0, 0, 100), shadow_rect, border_radius=15)
        if selected_character == "spongebob":
            # Animated selection effect
            selection_scale = 1.0 + 0.05 * math.sin(pulse_time * 2)
            selection_rect = spongebob_rect.inflate(
                int(spongebob_rect.width * (selection_scale - 1)), 
                int(spongebob_rect.height * (selection_scale - 1))
            )
            pygame.draw.rect(screen, HIGHLIGHT_GOLD, selection_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, selection_rect, 4, border_radius=15)
        elif spongebob_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, spongebob_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, spongebob_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), spongebob_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, spongebob_rect, 2, border_radius=15)
        screen.blit(img, spongebob_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT_GOLD if selected_character == "spongebob" else (BUTTON_HOVER if spongebob_rect.collidepoint(mouse_pos) else BUTTON_PRIMARY)
        pygame.draw.rect(screen, color, spongebob_rect, border_radius=15)
        pygame.draw.rect(screen, BUTTON_ACCENT, spongebob_rect, 3, border_radius=15)

    # Draw Patrick image
    if character_images["patrick"]:
        img = pygame.transform.scale(character_images["patrick"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(patrick_rect.x + 5, patrick_rect.y + 5, image_size, image_size)
        pygame.draw.rect(screen, (0, 0, 0, 100), shadow_rect, border_radius=15)
        if selected_character == "patrick":
            # Animated selection effect
            selection_scale = 1.0 + 0.05 * math.sin(pulse_time * 2)
            selection_rect = patrick_rect.inflate(
                int(patrick_rect.width * (selection_scale - 1)), 
                int(patrick_rect.height * (selection_scale - 1))
            )
            pygame.draw.rect(screen, HIGHLIGHT_GOLD, selection_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, selection_rect, 4, border_radius=15)
        elif patrick_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, patrick_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, patrick_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), patrick_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, patrick_rect, 2, border_radius=15)
        screen.blit(img, patrick_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT_GOLD if selected_character == "patrick" else (BUTTON_HOVER if patrick_rect.collidepoint(mouse_pos) else BUTTON_PRIMARY)
        pygame.draw.rect(screen, color, patrick_rect, border_radius=15)
        pygame.draw.rect(screen, BUTTON_ACCENT, patrick_rect, 3, border_radius=15)

    # Draw Squidward image
    if character_images["squidward"]:
        img = pygame.transform.scale(character_images["squidward"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(squidward_rect.x + 5, squidward_rect.y + 5, image_size, image_size)
        pygame.draw.rect(screen, (0, 0, 0, 100), shadow_rect, border_radius=15)
        if selected_character == "squidward":
            # Animated selection effect
            selection_scale = 1.0 + 0.05 * math.sin(pulse_time * 2)
            selection_rect = squidward_rect.inflate(
                int(squidward_rect.width * (selection_scale - 1)), 
                int(squidward_rect.height * (selection_scale - 1))
            )
            pygame.draw.rect(screen, HIGHLIGHT_GOLD, selection_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, selection_rect, 4, border_radius=15)
        elif squidward_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, squidward_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, squidward_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), squidward_rect, border_radius=15)
            pygame.draw.rect(screen, BUTTON_ACCENT, squidward_rect, 2, border_radius=15)
        screen.blit(img, squidward_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT_GOLD if selected_character == "squidward" else (BUTTON_HOVER if squidward_rect.collidepoint(mouse_pos) else BUTTON_PRIMARY)
        pygame.draw.rect(screen, color, squidward_rect, border_radius=15)
        pygame.draw.rect(screen, BUTTON_ACCENT, squidward_rect, 3, border_radius=15)

    # Draw character names below images with shadows
    spongebob_text = button_font.render("Spongebob", True, TEXT_PRIMARY)
    spongebob_shadow = button_font.render("Spongebob", True, TEXT_SHADOW)
    spongebob_text_rect = spongebob_text.get_rect(center=(spongebob_rect.centerx, spongebob_rect.bottom + 30))
    spongebob_shadow_rect = spongebob_shadow.get_rect(center=(spongebob_rect.centerx + 2, spongebob_rect.bottom + 32))
    screen.blit(spongebob_shadow, spongebob_shadow_rect)
    screen.blit(spongebob_text, spongebob_text_rect)

    patrick_text = button_font.render("Patrick", True, TEXT_PRIMARY)
    patrick_shadow = button_font.render("Patrick", True, TEXT_SHADOW)
    patrick_text_rect = patrick_text.get_rect(center=(patrick_rect.centerx, patrick_rect.bottom + 30))
    patrick_shadow_rect = patrick_shadow.get_rect(center=(patrick_rect.centerx + 2, patrick_rect.bottom + 32))
    screen.blit(patrick_shadow, patrick_shadow_rect)
    screen.blit(patrick_text, patrick_text_rect)

    squidward_text = button_font.render("Squidward", True, TEXT_PRIMARY)
    squidward_shadow = button_font.render("Squidward", True, TEXT_SHADOW)
    squidward_text_rect = squidward_text.get_rect(center=(squidward_rect.centerx, squidward_rect.bottom + 30))
    squidward_shadow_rect = squidward_shadow.get_rect(center=(squidward_rect.centerx + 2, squidward_rect.bottom + 32))
    screen.blit(squidward_shadow, squidward_shadow_rect)
    screen.blit(squidward_text, squidward_text_rect)

    # Draw character descriptions
    descriptions = {
        "spongebob": "The optimistic sea sponge",
        "patrick": "The lovable starfish",
        "squidward": "The grumpy neighbor"
    }
    
    desc_text = character_font.render(descriptions[selected_character], True, TEXT_PRIMARY)
    desc_shadow = character_font.render(descriptions[selected_character], True, TEXT_SHADOW)
    desc_rect = desc_text.get_rect(center=(WIDTH // 2, 500))
    desc_shadow_rect = desc_shadow.get_rect(center=(WIDTH // 2 + 2, 502))
    screen.blit(desc_shadow, desc_shadow_rect)
    screen.blit(desc_text, desc_rect)

    # Draw Back button with shadow
    back_hover = back_button.collidepoint(mouse_pos)
    draw_animated_button(screen, back_button, BUTTON_PRIMARY,
                        BUTTON_HOVER, BUTTON_ACCENT, "BACK TO MENU", TEXT_PRIMARY,
                        button_font, back_hover)

def load_leaderboard():
    try:
        with open("leaderboard.json", "r") as f:
            data = json.load(f)
            if isinstance(data, list):
                return data
    except (FileNotFoundError, json.JSONDecodeError, ValueError):
        pass
    return []

def draw_leaderboard():
    """Draw the leaderboard screen"""
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        draw_gradient_background()

    draw_clouds()

    for star in stars:
        star.update()
        star.draw(screen)

    overlay = pygame.Surface((WIDTH, HEIGHT), pygame.SRCALPHA)
    overlay.fill((0, 0, 0, 150))
    screen.blit(overlay, (0, 0))

    title_scale = 1.0 + 0.03 * math.sin(pulse_time)
    title_text = title_font.render("LEADERBOARD", True, HIGHLIGHT_GOLD)
    scaled_title = pygame.transform.scale(title_text,
                                         (int(title_text.get_width() * title_scale),
                                          int(title_text.get_height() * title_scale)))
    title_rect = scaled_title.get_rect(center=(WIDTH // 2, 60))
    screen.blit(scaled_title, title_rect)

    entries = load_leaderboard()

    if not entries:
        no_data = instruction_font.render("No scores yet!", True, TEXT_PRIMARY)
        no_rect = no_data.get_rect(center=(WIDTH // 2, HEIGHT // 2))
        screen.blit(no_data, no_rect)
    else:
        header_y = 120
        headers = [("RANK", 50), ("NAME", 120), ("SCORE", 310), ("LEVEL", 430), ("CHAR", 540)]
        for text, x in headers:
            h_text = character_font.render(text, True, (150, 150, 150))
            screen.blit(h_text, (x, header_y))

        pygame.draw.line(screen, (80, 80, 100), (40, header_y + 30), (WIDTH - 40, header_y + 30), 2)

        y_pos = header_y + 45
        rank_colors = [(255, 215, 0), (192, 192, 192), (205, 127, 50)]

        for i, entry in enumerate(entries[:10]):
            row_color = (40, 40, 60) if i % 2 == 0 else (20, 20, 40)
            pygame.draw.rect(screen, row_color, (40, y_pos - 5, WIDTH - 80, 30), border_radius=5)

            rank_color = rank_colors[i] if i < 3 else (150, 150, 150)
            rank_text = character_font.render(f"#{i + 1}", True, rank_color)
            screen.blit(rank_text, (50, y_pos))

            name_color = rank_colors[i] if i < 3 else (255, 255, 255)
            name_text = character_font.render(entry.get("name", "???"), True, name_color)
            screen.blit(name_text, (120, y_pos))

            score_text = character_font.render(str(entry.get("score", 0)), True, (0, 255, 136))
            screen.blit(score_text, (310, y_pos))

            level_text = character_font.render(f"Lv.{entry.get('level', 1)}", True, (135, 206, 235))
            screen.blit(level_text, (430, y_pos))

            char_text = character_font.render(entry.get("character", "?")[:8].title(), True, (200, 200, 200))
            screen.blit(char_text, (540, y_pos))

            y_pos += 35

    mouse_pos = pygame.mouse.get_pos()
    back_hover = back_button.collidepoint(mouse_pos)
    draw_animated_button(screen, back_button, BUTTON_PRIMARY,
                        BUTTON_HOVER, BUTTON_ACCENT, "BACK TO MENU", TEXT_PRIMARY,
                        button_font, back_hover)

# Initialize stars for background
for _ in range(50):
    stars.append(Star())

# Main game loop
running = True
clock = pygame.time.Clock()
while running:
    for event in pygame.event.get():
        if event.type == pygame.QUIT:
            running = False
        
        if event.type == pygame.MOUSEBUTTONDOWN:
            mouse_pos = pygame.mouse.get_pos()
            
            if current_state == STATE_MENU:
                if start_button.collidepoint(mouse_pos):
                    print("Start - Launching game!")
                    if click_sound:
                        click_sound.play()
                    launch_game()
                    
                elif how_to_play_button.collidepoint(mouse_pos):
                    print("How to Play")
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_HOW_TO_PLAY
                    
                elif options_button.collidepoint(mouse_pos):
                    print("Characters")
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_OPTIONS

                elif leaderboard_button.collidepoint(mouse_pos):
                    print("Leaderboard")
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_LEADERBOARD
                    
                elif exit_button.collidepoint(mouse_pos):
                    print("Exit - Goodbye!")
                    if click_sound:
                        click_sound.play()
                    running = False

                elif mute_button.collidepoint(mouse_pos):
                    toggle_music()
            
            elif current_state == STATE_HOW_TO_PLAY:
                if back_button.collidepoint(mouse_pos):
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_MENU
            
            elif current_state == STATE_OPTIONS:
                if back_button.collidepoint(mouse_pos):
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_MENU
                elif spongebob_rect.collidepoint(mouse_pos):
                    selected_character = "spongebob"
                    if select_sound:
                        select_sound.play()
                elif patrick_rect.collidepoint(mouse_pos):
                    selected_character = "patrick"
                    if select_sound:
                        select_sound.play()
                elif squidward_rect.collidepoint(mouse_pos):
                    selected_character = "squidward"
                    if select_sound:
                        select_sound.play()

            elif current_state == STATE_LEADERBOARD:
                if back_button.collidepoint(mouse_pos):
                    if click_sound:
                        click_sound.play()
                    current_state = STATE_MENU

    # Draw the appropriate screen based on current state
    if current_state == STATE_MENU:
        draw_menu()
    elif current_state == STATE_HOW_TO_PLAY:
        draw_how_to_play()
    elif current_state == STATE_OPTIONS:
        draw_options()
    elif current_state == STATE_LEADERBOARD:
        draw_leaderboard()
    
    # Update display
    pygame.display.flip()
    clock.tick(60)  # Limit to 60 FPS
    
# Quit Pygame
pygame.quit()
sys.exit()