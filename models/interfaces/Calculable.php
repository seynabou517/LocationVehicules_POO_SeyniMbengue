<?php
interface Calculable {
    public function calculerPrixLocation($jours);
    public function calculerAssurance();
    public function calculerTotal($jours);
}
?>