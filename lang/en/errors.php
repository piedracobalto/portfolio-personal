<?php

return [

    'label' => 'Error',
    'brand' => 'Pedro Cuomo Ghio',
    'back_home' => 'Back to home',
    'foot' => "If it still doesn't work, try again in a few minutes.",

    'titles' => [
        400 => "We couldn't understand your request.",
        401 => 'You need to sign in.',
        402 => "This content isn't available.",
        403 => "You don't have access to this page.",
        404 => "We couldn't find this page.",
        405 => "This page can't be opened this way.",
        408 => 'The connection took too long.',
        419 => 'Your session expired.',
        429 => "You're going too fast.",
        500 => 'Something went wrong on our side.',
        502 => "We're having a temporary problem.",
        503 => "The site isn't available for a moment.",
        504 => 'The page took too long to load.',
    ],

    'descriptions' => [
        400 => 'The link may be incomplete or something may have been copied wrong. Go back home and try again.',
        401 => 'This content is private. Sign in to continue.',
        402 => "We couldn't show you this page right now. Go back home to keep browsing.",
        403 => 'It looks like this content is private or not available to you. You can go back home and choose another section.',
        404 => 'The link may have changed or the address may be mistyped. Go back home and choose one of the three sections.',
        405 => 'Try entering from the home page or from the section menu.',
        408 => 'Check your internet connection and try again.',
        419 => 'For security, we closed your session after a period of inactivity. Try again.',
        429 => 'You made too many requests in a row. Wait a few seconds and try again.',
        500 => "It wasn't your fault. We're working on it; try again in a few minutes.",
        502 => "We couldn't complete the load. Try again in a few minutes.",
        503 => "We're working to be back as soon as possible. Try again in a few minutes.",
        504 => 'This may be a temporary problem. Try again in a few minutes.',
    ],

    'eyebrows' => [
        400 => "Let's check the link",
        401 => 'Private content',
        403 => 'Private content',
        404 => 'We got lost',
        408 => 'Slow connection',
        419 => 'Session expired',
        429 => 'Take a breath',
    ],

    'defaults' => [
        'server_title' => 'Something went wrong on our side.',
        'client_title' => "We couldn't show this page.",
        'server_description' => "It wasn't your fault. Try again in a few minutes.",
        'client_description' => 'Check the address or go back home to keep browsing.',
        'server_eyebrow' => "It's not your fault",
        'client_eyebrow' => "Something didn't go as expected",
    ],

];
