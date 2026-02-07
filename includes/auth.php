<?php
/*
 * E-commerce Platform - rskworld.in
 * Session and authentication bootstrap.
 * Author: Molla Samser (Founder - RSK World)
 * Website: https://rskworld.in
 * Email: help@rskworld.in | support@rskworld.in
 * Phone: +91 93305 39277
 * Address: Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
 * Year: 2026
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
