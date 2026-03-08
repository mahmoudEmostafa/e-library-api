<?php

// app/Helpers/file_helpers.php

use Illuminate\Support\Facades\Storage;

if (! function_exists('delete_public_file')) {
    function delete_public_file(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
