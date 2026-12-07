<?php
/**
 * Plugin Name: het weer
 * Description: plugin voor het weer
 * Version: 0.4.0
 * Author: Loek
 */

add_action('wp_body_open', 'hetweer_toon_weer');
add_action('admin_menu', 'hetweer_menu_pagina');
add_action('admin_init', 'hetweer_settings_registreren');

function hetweer_toon_weer()
{
    // Settings ophalen
    $titel = get_option('hetweer_titel', 'Het weer in Nijmegen');
    $dagen = get_option('hetweer_dagen', '3');
    $eenheid = get_option('hetweer_eenheid', 'celsius');

    // Weer ophalen (Nijmegen staat vast in de URL)
    $response = wp_remote_get('https://api.open-meteo.com/v1/forecast?latitude=51.84&longitude=5.86'
        . '&daily=temperature_2m_max,temperature_2m_min'
        . '&forecast_days=' . intval($dagen)
        . '&temperature_unit=' . $eenheid
        . '&timezone=Europe/Amsterdam');
    $data = json_decode(wp_remote_retrieve_body($response), true);

    // Teken kiezen
    $teken = ($eenheid == 'fahrenheit') ? '°F' : '°C';

    // Elke dag laten zien
    echo '<p><strong>' . esc_html($titel) . '</strong></p>';
    echo '<ul>';
    for ($i = 0; $i < count($data['daily']['time']); $i++) {
        echo '<li>' . $data['daily']['time'][$i] . ': '
            . $data['daily']['temperature_2m_min'][$i] . ' tot '
            . $data['daily']['temperature_2m_max'][$i] . ' ' . $teken . '</li>';
    }
    echo '</ul>';
}


function hetweer_menu_pagina()
{
    add_options_page(
        'Het Weer Instellingen',      // Titel bovenaan de pagina
        'Het Weer',                   // Naam in het menu
        'manage_options',             // Alleen admins mogen erin
        'hetweer-instellingen',       // Menu slug (unieke naam van je pagina)
        'hetweer_toon_instellingen'   // Functie die de pagina tekent (stap 5)
    );
}


function hetweer_settings_registreren()
{
    register_setting('hetweer_settings_group', 'hetweer_plaatsnaam');
    register_setting('hetweer_settings_group', 'hetweer_dagen');
    register_setting('hetweer_settings_group', 'hetweer_eenheid');

    add_settings_section(
        'hetweer_main_section',       // ID van de sectie
        'Weer instellingen',          // Kopje op de pagina
        'hetweer_section_callback',   // Functie voor een tekstje eronder
        'hetweer-instellingen'        // Op welke pagina (= je slug)
    );

    add_settings_field(
        'hetweer_plaatsnaam',
        'Plaatsnaam',
        'hetweer_plaatsnaam_callback',
        'hetweer-instellingen',
        'hetweer_main_section'
    );

    add_settings_field(
        'hetweer_dagen',
        'Aantal dagen vooruit',
        'hetweer_dagen_callback',
        'hetweer-instellingen',
        'hetweer_main_section'
    );

    add_settings_field(
        'hetweer_eenheid',
        'Eenheid',
        'hetweer_eenheid_callback',
        'hetweer-instellingen',
        'hetweer_main_section'
    );
}
function hetweer_section_callback()
{
    echo '<p>Kies van welke plaats je het weer wilt tonen en hoeveel dagen vooruit.</p>';
}
function hetweer_plaatsnaam_callback()
{
    $value = get_option('hetweer_plaatsnaam', 'Nijmegen');
    ?>
    <input type="text" name="hetweer_plaatsnaam" value="<?php echo esc_attr($value); ?>" />
    <?php
}
function hetweer_dagen_callback()
{
    $value = get_option('hetweer_dagen', '3');
    ?>
    <input type="number" min="1" max="16" name="hetweer_dagen" value="<?php echo esc_attr($value); ?>" />
    <?php
}
function hetweer_eenheid_callback()
{
    $value = get_option('hetweer_eenheid', 'celsius');
    ?>
    <select name="hetweer_eenheid">
        <option value="celsius" <?php selected($value, 'celsius'); ?>>Celsius (°C)</option>
        <option value="fahrenheit" <?php selected($value, 'fahrenheit'); ?>>Fahrenheit (°F)</option>
    </select>
    <?php
}
function hetweer_toon_instellingen()
{
    ?>
    <div class="wrap">
        <h1>Het Weer Instellingen</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('hetweer_settings_group');   // je groep uit stap 2
            do_settings_sections('hetweer-instellingen'); // je slug uit stap 1
            submit_button();
            ?>
        </form>
    </div>
    <?php
}
