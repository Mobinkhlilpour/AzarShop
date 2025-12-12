<?php

function fa_number($number) {
    $fa_digits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    $en_digits = ['0','1','2','3','4','5','6','7','8','9'];
    return str_replace($en_digits, $fa_digits, $number);
}
