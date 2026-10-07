<?php
namespace App\Strategies;

interface SendEmailInterface
{
    public function getFollowingStates($data, $horas, $archivo = null);
}
