<?php
function raynIcon(string $name): string
{
    $icons = [
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>',
        'heart' => '<path d="M12 21 3.8 12.8C-.7 8.3 5.7 2 10.1 6.4L12 8.3l1.9-1.9c4.4-4.4 10.8 1.9 6.3 6.4Z"/>',
        'user' => '<circle cx="12" cy="7" r="4.25"/><path d="M3 21a9 9 0 0 1 18 0Z"/>',
        'bag' => '<rect x="4" y="7" width="16" height="14" rx="1"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/>',
        'lock' => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3m-5 5v2"/>',
        'mail' => '<rect x="2" y="4.5" width="20" height="15" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'eye' => '<path d="M2 12s4-6 10-6 10 6 10 6-4 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.4"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'exit' => '<path d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5m1-8H3m8-3 3 3-3 3"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'telegram' => '<path fill="currentColor" stroke="none" d="M21.5 3.8 2.8 11.1c-.8.3-.8 1.4 0 1.7l4.7 1.5 10.8-7-8.6 8.6-.3 4.5c.6 0 .8-.3 1.1-.6l2.2-2.1 4.7 3.5c.8.4 1.4.2 1.6-.8l3.2-15.1c.2-1-.3-1.6-.7-1.5Z"/>',
        'vk' => '<path fill="currentColor" stroke="none" d="M3 6h3c.4 4.5 2.3 7 3.7 7.5V6h2.9v4.3c1.7-.2 3.6-2.1 4.2-4.3h2.9c-.5 2.6-2.4 4.5-3.7 5.3 1.3.7 3.5 2.4 4.3 5.4h-3.2c-.7-2.1-2.4-3.7-4.5-3.9v3.9h-.4C6.5 16.7 3.4 12.8 3 6Z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7h.01"/>',
        'tiktok' => '<path fill="currentColor" stroke="none" d="M13.5 3h3c.1 1.9 1.1 3.5 4 4v3a8 8 0 0 1-4-1.2v6.8a5.4 5.4 0 1 1-5.3-5.4h.7v3.1a2.5 2.5 0 1 0 1.6 2.3Z"/>',
        'chevron' => '<path d="m5 9 7 7 7-7"/>',
    ];

    return '<svg class="rayn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$name].'</svg>';
}
