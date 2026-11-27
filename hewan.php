
<?php

class Hewan
{
    private $nama;
    private $umur;

    // Method setter
    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function setUmur($umur)
    {
        $this->umur = $umur;
    }

    // Method getter
    public function getNama()
    {
        return $this->nama;
    }

    public function getUmur()
    {
        return $this->umur;
    }
}

?>
