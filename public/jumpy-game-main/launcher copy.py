import pygame
import sys
import subprocess

# Initialize Pygame
pygame.init()

# Screen dimensions
WIDTH, HEIGHT = 650, 700
screen = pygame.display.set_mode((WIDTH, HEIGHT))
pygame.display.set_caption("Jumpy Game Menu")

# Color palette that complements the background image
SKY_ORANGE = (255, 140, 90)  # Matches the orange-red sky
WOOD_BROWN = (139, 90, 43)  # Matches the wooden cabin
MECHANICAL_BLUE = (70, 130, 180)  # Matches the blue mechanical building
TENT_ORANGE = (255, 165, 0)  # Matches the orange tent
FLAG_GREEN = (34, 139, 34)  # Matches the green flags
WHITE = (255, 255, 255)
BLACK = (0, 0, 0)
HIGHLIGHT = (255, 220, 180)  # Light orange highlight

# Button colors (matching the background theme)
BUTTON_NORMAL = (135, 206, 235, 180)  # Sky blue with transparency
BUTTON_HOVER = (70, 130, 180)         # Darker blue for hover
BUTTON_BORDER = BLACK                 # Black border for contrast

# Initialize Pygame
pygame.init()

# Initialize Mixer
pygame.mixer.init()

# Load and play background music
pygame.mixer.music.load("SpongeBob SquarePants_ Closing Theme Song (INCOMPLETE).mp3")
pygame.mixer.music.set_volume(0.5)
pygame.mixer.music.play(-1)  # loop forever


# Fonts
try:
    title_font = pygame.font.SysFont('Comic Sans MS', 64, bold=True)
    button_font = pygame.font.SysFont('Comic Sans MS', 36)
    instruction_font = pygame.font.SysFont('Comic Sans MS', 28)
except:
    title_font = pygame.font.SysFont('Arial', 64, bold=True)
    button_font = pygame.font.SysFont('Arial', 36)
    instruction_font = pygame.font.SysFont('Arial', 28)

# Load background image from local file
try:
    background_image = pygame.image.load("HAHAHAHAHAHAH.png")
    background_image = pygame.transform.scale(background_image, (WIDTH, HEIGHT))
    print("Background image loaded successfully!")
except pygame.error as e:
    print(f"Error loading background image: {e}")
    print("Using solid color instead.")
    background_image = None

# Button properties
button_width = 300
button_height = 80
button_margin = 30
button_x = (WIDTH - button_width) // 2
 
# Calculate button po   itions for main menu
start_y = 250
how_to_play_y = start_y + button_height + button_margin
options_y = how_to_play_y + button_height + button_margin
exit_y = options_y + button_height + button_margin

# Create button rectangles for main menu
start_button = pygame.Rect(button_x, start_y, button_width, button_height)
how_to_play_button = pygame.Rect(button_x, how_to_play_y, button_width, button_height)
options_button = pygame.Rect(button_x, options_y, button_width, button_height)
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
image_size = 120
image_margin = 50
total_width = 3 * image_size + 2 * image_margin
start_x = (WIDTH - total_width) // 2

spongebob_rect = pygame.Rect(start_x, 300, image_size, image_size)
patrick_rect = pygame.Rect(start_x + image_size + image_margin, 300, image_size, image_size)
squidward_rect = pygame.Rect(start_x + 2 * (image_size + image_margin), 300, image_size, image_size)

def toggle_music():
    """Toggle background music on/off"""
    global music_muted
    music_muted = not music_muted
    if music_muted:
        pygame.mixer.music.pause()
    else:
        pygame.mixer.music.unpause()

def launch_game():
    """Launch the main Tkinter game"""
    try:
        # Launch the JumpyGame.py script with selected character
        subprocess.Popen([sys.executable, "JumpyGame.py", selected_character])
        pygame.quit()
        sys.exit()
    except Exception as e:
        print(f"Error launching game: {e}")

def draw_menu():
    """Draw the main menu screen"""
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        screen.fill(SKY_ORANGE)  # Use sky orange as fallback background
    
    # Draw title with colors that match the theme
    title_text = title_font.render("JUMPY", True, WHITE)
    title_rect = title_text.get_rect(center=(WIDTH // 2, 80))
    # Add a shadow effect for better visibility
    shadow_text = title_font.render("JUMPY", True, BLACK)
    shadow_rect = shadow_text.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(shadow_text, shadow_rect)
    screen.blit(title_text, title_rect)
    
    subtitle_text = button_font.render("GAME", True, TENT_ORANGE)
    subtitle_rect = subtitle_text.get_rect(center=(WIDTH // 2, 140))
    screen.blit(subtitle_text, subtitle_rect)
    
    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()
    
    # Draw Start button
    start_color = BUTTON_HOVER if start_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((start_button.width, start_button.height), pygame.SRCALPHA)
        button_surface.fill(start_color)
        screen.blit(button_surface, start_button.topleft)
    else:
        pygame.draw.rect(screen, start_color, start_button, border_radius=15)
    pygame.draw.rect(screen, BUTTON_BORDER, start_button, 3, border_radius=15)
    start_text = button_font.render("START", True, WHITE)
    start_text_rect = start_text.get_rect(center=start_button.center)
    screen.blit(start_text, start_text_rect)
    
    # Draw How to Play button
    how_to_play_color = BUTTON_HOVER if how_to_play_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((how_to_play_button.width, how_to_play_button.height), pygame.SRCALPHA)
        button_surface.fill(how_to_play_color)
        screen.blit(button_surface, how_to_play_button.topleft)
    else:
        pygame.draw.rect(screen, how_to_play_color, how_to_play_button, border_radius=15)
    pygame.draw.rect(screen, BUTTON_BORDER, how_to_play_button, 3, border_radius=15)
    how_to_play_text = button_font.render("HOW TO PLAY", True, WHITE)
    how_to_play_text_rect = how_to_play_text.get_rect(center=how_to_play_button.center)
    screen.blit(how_to_play_text, how_to_play_text_rect)
    
    # Draw Options button
    options_color = BUTTON_HOVER if options_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((options_button.width, options_button.height), pygame.SRCALPHA)
        button_surface.fill(options_color)
        screen.blit(button_surface, options_button.topleft)
    else:
        pygame.draw.rect(screen, options_color, options_button, border_radius=15)
    pygame.draw.rect(screen, BUTTON_BORDER, options_button, 3, border_radius=15)
    options_text = button_font.render("CHARACTERS", True, WHITE)
    options_text_rect = options_text.get_rect(center=options_button.center)
    screen.blit(options_text, options_text_rect)
    
    # Draw Exit button
    exit_color = BUTTON_HOVER if exit_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((exit_button.width, exit_button.height), pygame.SRCALPHA)
        button_surface.fill(exit_color)
        screen.blit(button_surface, exit_button.topleft)
    else:
        pygame.draw.rect(screen, exit_color, exit_button, border_radius=15)
    pygame.draw.rect(screen, BUTTON_BORDER, exit_button, 3, border_radius=15)
    exit_text = button_font.render("EXIT", True, WHITE)
    exit_text_rect = exit_text.get_rect(center=exit_button.center)
    screen.blit(exit_text, exit_text_rect)

    # Draw Mute button
    mute_color = BUTTON_HOVER if mute_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((mute_button.width, mute_button.height), pygame.SRCALPHA)
        button_surface.fill(mute_color)
        screen.blit(button_surface, mute_button.topleft)
    else:
        pygame.draw.rect(screen, mute_color, mute_button, border_radius=10)
    pygame.draw.rect(screen, BUTTON_BORDER, mute_button, 2, border_radius=10)

    # Draw speaker icon (simple representation)
    if music_muted:
        # Draw X for muted
        pygame.draw.line(screen, WHITE, (mute_button.left + 10, mute_button.top + 10),
                        (mute_button.right - 10, mute_button.bottom - 10), 3)
        pygame.draw.line(screen, WHITE, (mute_button.right - 10, mute_button.top + 10),
                        (mute_button.left + 10, mute_button.bottom - 10), 3)
    else:
        # Draw speaker symbol
        pygame.draw.polygon(screen, WHITE, [(mute_button.left + 15, mute_button.top + 15),
                                           (mute_button.left + 15, mute_button.bottom - 15),
                                           (mute_button.left + 25, mute_button.bottom - 20),
                                           (mute_button.left + 25, mute_button.top + 20)])
        # Sound waves
        pygame.draw.arc(screen, WHITE, (mute_button.left + 25, mute_button.top + 10, 15, 30), -1.57, 1.57, 2)
        pygame.draw.arc(screen, WHITE, (mute_button.left + 30, mute_button.top + 5, 15, 40), -1.57, 1.57, 2)

def draw_how_to_play():
    """Draw the how to play instructions screen"""
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        screen.fill(SKY_ORANGE)  # Use sky orange as fallback background
    
    # Draw title
    title_text = title_font.render("HOW TO PLAY", True, WHITE)
    title_rect = title_text.get_rect(center=(WIDTH // 2, 80))
    # Add a shadow effect for better visibility
    shadow_text = title_font.render("HOW TO PLAY", True, BLACK)
    shadow_rect = shadow_text.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(shadow_text, shadow_rect)
    screen.blit(title_text, title_rect)
    
    # Draw instructions with better styling
    instructions = [
        "Click 'SPACE' to jump",
        "Click LEFT ARROW to move left",
        "Click RIGHT ARROW to move right",
        "Avoid falling off the screen",
        "Land on platforms to survive longer"
    ]

    # Add a semi-transparent background panel for instructions
    panel_width = 500
    panel_height = len(instructions) * 60 + 40
    panel_x = (WIDTH - panel_width) // 2
    panel_y = 180
    panel_rect = pygame.Rect(panel_x, panel_y, panel_width, panel_height)
    pygame.draw.rect(screen, (0, 0, 0, 150), panel_rect, border_radius=20)
    pygame.draw.rect(screen, WOOD_BROWN, panel_rect, 4, border_radius=20)

    y_pos = 220
    for instruction in instructions:
        inst_text = instruction_font.render(instruction, True, WHITE)
        inst_rect = inst_text.get_rect(center=(WIDTH // 2, y_pos))
        # Add shadow for better visibility
        shadow_inst = instruction_font.render(instruction, True, BLACK)
        shadow_rect = shadow_inst.get_rect(center=(WIDTH // 2 + 2, y_pos + 2))
        screen.blit(shadow_inst, shadow_rect)
        screen.blit(inst_text, inst_rect)
        y_pos += 60
    
    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()
    
    # Draw Back button with shadow
    back_color = BUTTON_HOVER if back_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    # Shadow
    shadow_rect = pygame.Rect(back_button.x + 3, back_button.y + 3, back_button.width, back_button.height)
    pygame.draw.rect(screen, BLACK, shadow_rect, border_radius=15)
    if len(BUTTON_NORMAL) == 4:  # If transparent color
        # Create a surface for the button with transparency
        button_surface = pygame.Surface((back_button.width, back_button.height), pygame.SRCALPHA)
        button_surface.fill(back_color)
        screen.blit(button_surface, back_button.topleft)
    else:
        pygame.draw.rect(screen, back_color, back_button, border_radius=15)
    pygame.draw.rect(screen, WOOD_BROWN, back_button, 3, border_radius=15)
    back_text = button_font.render("BACK", True, WHITE)
    back_shadow = button_font.render("BACK", True, BLACK)
    back_text_rect = back_text.get_rect(center=back_button.center)
    back_shadow_rect = back_shadow.get_rect(center=(back_button.centerx + 2, back_button.centery + 2))
    screen.blit(back_shadow, back_shadow_rect)
    screen.blit(back_text, back_text_rect)

def draw_options():
    """Draw the options screen"""
    # Draw background
    if background_image:
        screen.blit(background_image, (0, 0))
    else:
        screen.fill(SKY_ORANGE)  # Use sky orange as fallback background

    # Draw title
    title_text = title_font.render("CHARACTERS", True, WHITE)
    title_rect = title_text.get_rect(center=(WIDTH // 2, 80))
    # Add a shadow effect for better visibility
    shadow_text = title_font.render("CHARACTERS", True, BLACK)
    shadow_rect = shadow_text.get_rect(center=(WIDTH // 2 + 3, 83))
    screen.blit(shadow_text, shadow_rect)
    screen.blit(title_text, title_rect)

    # Draw character selection
    char_text = instruction_font.render("Select Character:", True, WHITE)
    char_rect = char_text.get_rect(center=(WIDTH // 2, 200))
    shadow_char = instruction_font.render("Select Character:", True, BLACK)
    shadow_char_rect = shadow_char.get_rect(center=(WIDTH // 2 + 2, 202))
    screen.blit(shadow_char, shadow_char_rect)
    screen.blit(char_text, char_rect)

    # Get mouse position for hover effects
    mouse_pos = pygame.mouse.get_pos()

    # Draw Spongebob image
    if character_images["spongebob"]:
        img = pygame.transform.scale(character_images["spongebob"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(spongebob_rect.x + 3, spongebob_rect.y + 3, image_size, image_size)
        pygame.draw.rect(screen, BLACK, shadow_rect, border_radius=15)
        if selected_character == "spongebob":
            pygame.draw.rect(screen, HIGHLIGHT, spongebob_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, spongebob_rect, 4, border_radius=15)
        elif spongebob_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, spongebob_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, spongebob_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), spongebob_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, spongebob_rect, 2, border_radius=15)
        screen.blit(img, spongebob_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT if selected_character == "spongebob" else (BUTTON_HOVER if spongebob_rect.collidepoint(mouse_pos) else BUTTON_NORMAL)
        pygame.draw.rect(screen, color, spongebob_rect, border_radius=15)
        pygame.draw.rect(screen, WOOD_BROWN, spongebob_rect, 3, border_radius=15)

    # Draw Patrick image
    if character_images["patrick"]:
        img = pygame.transform.scale(character_images["patrick"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(patrick_rect.x + 3, patrick_rect.y + 3, image_size, image_size)
        pygame.draw.rect(screen, BLACK, shadow_rect, border_radius=15)
        if selected_character == "patrick":
            pygame.draw.rect(screen, HIGHLIGHT, patrick_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, patrick_rect, 4, border_radius=15)
        elif patrick_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, patrick_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, patrick_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), patrick_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, patrick_rect, 2, border_radius=15)
        screen.blit(img, patrick_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT if selected_character == "patrick" else (BUTTON_HOVER if patrick_rect.collidepoint(mouse_pos) else BUTTON_NORMAL)
        pygame.draw.rect(screen, color, patrick_rect, border_radius=15)
        pygame.draw.rect(screen, WOOD_BROWN, patrick_rect, 3, border_radius=15)

    # Draw Squidward image
    if character_images["squidward"]:
        img = pygame.transform.scale(character_images["squidward"], (image_size, image_size))
        # Add shadow effect
        shadow_rect = pygame.Rect(squidward_rect.x + 3, squidward_rect.y + 3, image_size, image_size)
        pygame.draw.rect(screen, BLACK, shadow_rect, border_radius=15)
        if selected_character == "squidward":
            pygame.draw.rect(screen, HIGHLIGHT, squidward_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, squidward_rect, 4, border_radius=15)
        elif squidward_rect.collidepoint(mouse_pos):
            pygame.draw.rect(screen, BUTTON_HOVER, squidward_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, squidward_rect, 3, border_radius=15)
        else:
            pygame.draw.rect(screen, (255, 255, 255, 100), squidward_rect, border_radius=15)
            pygame.draw.rect(screen, WOOD_BROWN, squidward_rect, 2, border_radius=15)
        screen.blit(img, squidward_rect)
    else:
        # Fallback rectangle if image fails to load
        color = HIGHLIGHT if selected_character == "squidward" else (BUTTON_HOVER if squidward_rect.collidepoint(mouse_pos) else BUTTON_NORMAL)
        pygame.draw.rect(screen, color, squidward_rect, border_radius=15)
        pygame.draw.rect(screen, WOOD_BROWN, squidward_rect, 3, border_radius=15)

    # Draw character names below images with shadows
    spongebob_text = button_font.render("Spongebob", True, WHITE)
    spongebob_shadow = button_font.render("Spongebob", True, BLACK)
    spongebob_text_rect = spongebob_text.get_rect(center=(spongebob_rect.centerx, spongebob_rect.bottom + 25))
    spongebob_shadow_rect = spongebob_shadow.get_rect(center=(spongebob_rect.centerx + 2, spongebob_rect.bottom + 27))
    screen.blit(spongebob_shadow, spongebob_shadow_rect)
    screen.blit(spongebob_text, spongebob_text_rect)

    patrick_text = button_font.render("Patrick", True, WHITE)
    patrick_shadow = button_font.render("Patrick", True, BLACK)
    patrick_text_rect = patrick_text.get_rect(center=(patrick_rect.centerx, patrick_rect.bottom + 25))
    patrick_shadow_rect = patrick_shadow.get_rect(center=(patrick_rect.centerx + 2, patrick_rect.bottom + 27))
    screen.blit(patrick_shadow, patrick_shadow_rect)
    screen.blit(patrick_text, patrick_text_rect)

    squidward_text = button_font.render("Squidward", True, WHITE)
    squidward_shadow = button_font.render("Squidward", True, BLACK)
    squidward_text_rect = squidward_text.get_rect(center=(squidward_rect.centerx, squidward_rect.bottom + 25))
    squidward_shadow_rect = squidward_shadow.get_rect(center=(squidward_rect.centerx + 2, squidward_rect.bottom + 27))
    screen.blit(squidward_shadow, squidward_shadow_rect)
    screen.blit(squidward_text, squidward_text_rect)

    # Draw Back button with shadow
    back_color = BUTTON_HOVER if back_button.collidepoint(mouse_pos) else BUTTON_NORMAL
    # Shadow
    shadow_rect = pygame.Rect(back_button.x + 3, back_button.y + 3, back_button.width, back_button.height)
    pygame.draw.rect(screen, BLACK, shadow_rect, border_radius=15)
    pygame.draw.rect(screen, back_color, back_button, border_radius=15)
    pygame.draw.rect(screen, WOOD_BROWN, back_button, 3, border_radius=15)
    back_text = button_font.render("BACK", True, WHITE)
    back_shadow = button_font.render("BACK", True, BLACK)
    back_text_rect = back_text.get_rect(center=back_button.center)
    back_shadow_rect = back_shadow.get_rect(center=(back_button.centerx + 2, back_button.centery + 2))
    screen.blit(back_shadow, back_shadow_rect)
    screen.blit(back_text, back_text_rect)

# Main game loop
running = True
while running:
    for event in pygame.event.get():
        if event.type == pygame.QUIT:
            running = False
        
        if event.type == pygame.MOUSEBUTTONDOWN:
            mouse_pos = pygame.mouse.get_pos()
            
            if current_state == STATE_MENU:
                if start_button.collidepoint(mouse_pos):
                    print("Start - Launching game!")
                    launch_game()
                    
                elif how_to_play_button.collidepoint(mouse_pos):
                    print("How to Play")
                    current_state = STATE_HOW_TO_PLAY
                    
                elif options_button.collidepoint(mouse_pos):
                    print("Characters")
                    current_state = STATE_OPTIONS
                    
                elif exit_button.collidepoint(mouse_pos):
                    print("Exit - Goodbye!")
                    running = False

                elif mute_button.collidepoint(mouse_pos):
                    toggle_music()
            
            elif current_state == STATE_HOW_TO_PLAY:
                if back_button.collidepoint(mouse_pos):
                    current_state = STATE_MENU
            
            elif current_state == STATE_OPTIONS:
                if back_button.collidepoint(mouse_pos):
                    current_state = STATE_MENU
                elif spongebob_rect.collidepoint(mouse_pos):
                    selected_character = "spongebob"
                elif patrick_rect.collidepoint(mouse_pos):
                    selected_character = "patrick"
                elif squidward_rect.collidepoint(mouse_pos):
                    selected_character = "squidward"
    
    # Draw the appropriate screen based on current state
    if current_state == STATE_MENU:
        draw_menu()
    elif current_state == STATE_HOW_TO_PLAY:
        draw_how_to_play()
    elif current_state == STATE_OPTIONS:
        draw_options()
    
    # Update display
    pygame.display.flip()

# Quit Pygame
pygame.quit()
sys.exit()