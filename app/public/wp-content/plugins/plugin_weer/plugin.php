<?php
/**
 * Plugin Name: het weer
 * Description: plugin voor het weer
 * Version: 0.3.0
 * Author: Loek
 */

add_action('wp_body_open', 'hetweer_toon_weer');

function hetweer_toon_weer()
{
    $response = wp_remote_get('https://api.open-meteo.com/v1/forecast?latitude=51.84&longitude=5.86&current=temperature_2m');
    $data = json_decode(wp_remote_retrieve_body($response), true);

    echo '<p>Temperatuur in Nijmegen: ' . $data['current']['temperature_2m'] . ' °C</p>';
}