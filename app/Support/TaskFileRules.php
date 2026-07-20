<?php

namespace App\Support;

class TaskFileRules
{
    const MAX_FILE_SIZE_KB = 25600; // 25MB per file
    const MAX_FILES_PER_UPLOAD = 10;
    
    // Deliberately broad — validate on size and count, NOT a narrow whitelist. 
    // Still exclude executable/script types for basic safety:
    const BLOCKED_EXTENSIONS = ['exe', 'bat', 'sh', 'cmd', 'msi', 'app'];

    public static function rules(): array {
        return [
            'files.*' => 'file|max:' . self::MAX_FILE_SIZE_KB . 
                '|not_in:' . implode(',', self::BLOCKED_EXTENSIONS),
            'files' => 'array|max:' . self::MAX_FILES_PER_UPLOAD,
        ];
    }
}
