<?php
declare(strict_types=1);

namespace App\Services;

final class TsukamotoService
{
    private int $min = 0;
    private int $max = 500;

    public function calculate(int $permintaan, int $persediaan): array
    {
        $permintaan = $this->clamp($permintaan, $this->min, $this->max);
        $persediaan = $this->clamp($persediaan, $this->min, $this->max);

        // Derajat keanggotaan input
        $permintaanTurun = $this->turun($permintaan, $this->min, $this->max);
        $permintaanNaik = $this->naik($permintaan, $this->min, $this->max);

        $persediaanSedikit = $this->turun($persediaan, $this->min, $this->max);
        $persediaanBanyak = $this->naik($persediaan, $this->min, $this->max);

        // Aturan Tsukamoto
        $rules = [
            $this->buildRule(
                'R1',
                'Permintaan turun & persediaan banyak -> produksi berkurang',
                min($permintaanTurun, $persediaanBanyak),
                'berkurang'
            ),
            $this->buildRule(
                'R2',
                'Permintaan turun & persediaan sedikit -> produksi berkurang',
                min($permintaanTurun, $persediaanSedikit),
                'berkurang'
            ),
            $this->buildRule(
                'R3',
                'Permintaan naik & persediaan banyak -> produksi bertambah',
                min($permintaanNaik, $persediaanBanyak),
                'bertambah'
            ),
            $this->buildRule(
                'R4',
                'Permintaan naik & persediaan sedikit -> produksi bertambah',
                min($permintaanNaik, $persediaanSedikit),
                'bertambah'
            ),
        ];

        $sumAlphaZ = 0.0;
        $sumAlpha = 0.0;

        foreach ($rules as $rule) {
            $sumAlphaZ += $rule['alpha'] * $rule['z'];
            $sumAlpha += $rule['alpha'];
        }

        $hasil = $sumAlpha === 0.0 ? 0.0 : ($sumAlphaZ / $sumAlpha);
        $hasilInt = (int) round($hasil);

        return [
            'inputs' => [
                'permintaan' => $permintaan,
                'persediaan' => $persediaan,
            ],
            'membership' => [
                'permintaan_turun' => round($permintaanTurun, 3),
                'permintaan_naik' => round($permintaanNaik, 3),
                'persediaan_sedikit' => round($persediaanSedikit, 3),
                'persediaan_banyak' => round($persediaanBanyak, 3),
            ],
            'rules' => $rules,
            'result_float' => $hasilInt,
            'result_int' => $hasilInt,
            'result_keterangan' => $this->getKeterangan($hasilInt),
            'ranges' => [
                'input' => [$this->min, $this->max],
                'output' => [$this->min, $this->max],
            ],
        ];
    }

    private function buildRule(string $code, string $label, float $alpha, string $type): array
    {
        $alpha = round($this->clampFloat($alpha, 0.0, 1.0), 4);

        if ($type === 'berkurang') {
            $z = $this->zBerkurang($alpha);
        } else {
            $z = $this->zBertambah($alpha);
        }

        return [
            'code' => $code,
            'label' => $label,
            'type' => $type,
            'alpha' => $alpha,
            'z' => round($z, 2),
        ];
    }

    private function turun(int|float $x, int|float $min, int|float $max): float
    {
        if ($x <= $min) {
            return 1.0;
        }

        if ($x >= $max) {
            return 0.0;
        }

        return ($max - $x) / ($max - $min);
    }

    private function naik(int|float $x, int|float $min, int|float $max): float
    {
        if ($x <= $min) {
            return 0.0;
        }

        if ($x >= $max) {
            return 1.0;
        }

        return ($x - $min) / ($max - $min);
    }

    private function zBerkurang(float $alpha): float
    {
        return $this->max - ($alpha * ($this->max - $this->min));
    }

    private function zBertambah(float $alpha): float
    {
        return $this->min + ($alpha * ($this->max - $this->min));
    }

    private function clamp(int|float $value, int|float $min, int|float $max): int|float
    {
        return max($min, min($max, $value));
    }

    private function clampFloat(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }

    private function getKeterangan(int $hasil): string
    {
        if ($hasil < 167) {
            return 'Produksi rendah. Permintaan masih tergolong aman.';
        }

        if ($hasil < 334) {
            return 'Produksi sedang. Sesuaikan dengan kondisi harian.';
        }

        return 'Produksi tinggi. Permintaan perlu diantisipasi.';
    }
}