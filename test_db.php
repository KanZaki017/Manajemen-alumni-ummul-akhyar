<?php
$u = App\Models\User::first();
$u->foto_profil = 'admin_photos/g6WKXaCpaZEix1QJjZeIIW47I5oLPiMGuymOdqpG.jpg';
$u->save();
echo "Done";
?>
