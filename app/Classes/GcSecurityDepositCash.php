<?php
/*
 *
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Classes;

abstract class GcSecurityDepositCash
{
    const Cash = 'Cash on Arrival';
    const Card = 'Card Swipe';
    const Transfer = 'Bank Transfer';
    const Other = 'Other';
}
