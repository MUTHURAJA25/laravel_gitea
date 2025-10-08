<?php

/**
 * Add active class for menus
 *
 * @param $parent
 * @param $child
 * @return string
 */
function setMenuActive($parent = null, $child = null): string
{
    $solutions = [
        'core_banking_solutions' => ['finbankz', 'signsuretm', 'saralkyc', 'chequemitra', 'autodebitx', 'finacctz', 'fingoldz'],
        'payment_solutions' => ['bizsettle', 'smartbbps'],
        'employeexpert' => ['employeexpert'],
        'finlyticz' => ['finlyticz']
    ];

    if (in_array($child, $solutions[$parent])) {
        $return = 'show';
    } else {
        $return = 'collapsed';
    }

    return $return;
}