<?php
/**
 * PERTH VIBE TAXIS - CENTRALIZED CONFIGURATION VARIABLES
 * 
 * Central PHP configuration system for business details, contact information,
 * branding, social links, developer credits, and demo mode settings.
 */

// Brand & Identity Details
$brandName       = 'Perth Vibe Taxis';
$brandShort      = 'Vibe Taxis';
$tagline         = 'Go With Care.';
$abn             = '90316103609';
$website         = 'https://vibetaxis.com.au/';

// Contact Information
$number          = '00000000';
$displayNumber   = '00000000';
$whatsapp        = '00000000';
$email           = 'booking@vibetaxis.com.au';
$secondaryEmail  = 'inquiry@vibetaxis.com.au';
$address         = 'Perth, Western Australia';
$serviceArea     = 'Perth, Western Australia';
$operatingHours  = 'Open 24 Hours, 7 Days';

// Developer Credits
$developerName   = 'Abdulwahab';
$developerTitle  = 'Abdulwahab Web Designer and Developer';
$developerUrl    = '#';
$copyrightYear   = 2026;

// Social Media Links
$socialLinks = [
    'facebook' => 'https://www.facebook.com/',
    'x'        => 'https://twitter.com/',
    'youtube'  => 'https://www.youtube.com/',
];
$facebookUrl = $socialLinks['facebook'];
$twitterUrl  = $socialLinks['x'];
$youtubeUrl  = $socialLinks['youtube'];

// Demo Mode Settings
$isDemoMode          = true;
$demoNoticePhone     = 'Demo Mode: ' . $number . ' is a placeholder number. Direct calling and dispatch are safely disabled in this preview.';
$demoNoticeWhatsApp  = 'Demo Mode: WhatsApp messaging is simulated in this preview.';
$demoNoticeBooking   = 'Demo Mode: Bookings are safely simulated without sending real requests.';
