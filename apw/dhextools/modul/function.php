<?php

function hashing($password, $hash = null)
{
    // MODE HASH
    if ($hash === null) {
        return password_hash($password, PASSWORD_ARGON2ID);
    }

    // MODE VERIFY
    return password_verify($password, $hash);
}