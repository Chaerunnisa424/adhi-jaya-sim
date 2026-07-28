<?php

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

/**
 * Regresi linear berganda (Ordinary Least Squares) murni PHP,
 * tanpa dependency ke library ML eksternal.
 *
 * Dipakai untuk Model B: Omzet = b0 + b1*hari_ke + b2*periode
 * tapi ditulis generik supaya bisa dipakai untuk n fitur.
 */
class OlsRegression
{
    /** @var float[] [intercept, koef_fitur_1, koef_fitur_2, ...] */
    public array $coefficients = [];

    /**
     * @param  array<int, array<int, float>>  $X  Baris fitur, mis. [[hari_ke, periode], ...]
     * @param  array<int, float>  $y  Target, mis. omzet_normalisasi
     */
    public function fit(array $X, array $y): static
    {
        $n = count($y);
        if ($n === 0 || count($X) !== $n) {
            throw new InvalidArgumentException('Jumlah baris X dan y harus sama dan tidak boleh kosong.');
        }

        // Tambahkan kolom intercept (nilai 1) di depan tiap baris
        $Xb = array_map(fn ($row) => array_merge([1.0], array_map('floatval', $row)), $X);

        $Xt = $this->transpose($Xb);
        $XtX = $this->matMul($Xt, $Xb);
        $XtY = $this->matVec($Xt, array_map('floatval', $y));

        $this->coefficients = $this->solve($XtX, $XtY);

        return $this;
    }

    /**
     * @param  array<int, float>  $x  Fitur satu baris, urutan harus sama seperti saat fit()
     */
    public function predict(array $x): float
    {
        if (empty($this->coefficients)) {
            throw new RuntimeException('Model belum di-fit. Panggil fit() dulu.');
        }

        $result = $this->coefficients[0]; // intercept
        foreach ($x as $i => $value) {
            $result += $this->coefficients[$i + 1] * $value;
        }

        return $result;
    }

    private function transpose(array $matrix): array
    {
        return array_map(null, ...$matrix);
    }

    private function matMul(array $A, array $B): array
    {
        $result = [];
        foreach ($A as $i => $rowA) {
            foreach (array_keys($B[0]) as $j) {
                $sum = 0.0;
                foreach ($rowA as $k => $val) {
                    $sum += $val * $B[$k][$j];
                }
                $result[$i][$j] = $sum;
            }
        }

        return $result;
    }

    private function matVec(array $A, array $v): array
    {
        $result = [];
        foreach ($A as $row) {
            $sum = 0.0;
            foreach ($row as $k => $val) {
                $sum += $val * $v[$k];
            }
            $result[] = $sum;
        }

        return $result;
    }

    /**
     * Selesaikan sistem persamaan linear A*x = b pakai Gaussian elimination
     * dengan partial pivoting.
     */
    private function solve(array $A, array $b): array
    {
        $n = count($b);

        for ($i = 0; $i < $n; $i++) {
            // Partial pivoting: cari baris dengan nilai absolut terbesar di kolom i
            $maxRow = $i;
            for ($k = $i + 1; $k < $n; $k++) {
                if (abs($A[$k][$i]) > abs($A[$maxRow][$i])) {
                    $maxRow = $k;
                }
            }
            [$A[$i], $A[$maxRow]] = [$A[$maxRow], $A[$i]];
            [$b[$i], $b[$maxRow]] = [$b[$maxRow], $b[$i]];

            if (abs($A[$i][$i]) < 1e-12) {
                throw new RuntimeException('Matriks singular, data tidak cukup bervariasi untuk fit regresi.');
            }

            for ($k = $i + 1; $k < $n; $k++) {
                $factor = $A[$k][$i] / $A[$i][$i];
                for ($j = $i; $j < $n; $j++) {
                    $A[$k][$j] -= $factor * $A[$i][$j];
                }
                $b[$k] -= $factor * $b[$i];
            }
        }

        // Back substitution
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $b[$i];
            for ($j = $i + 1; $j < $n; $j++) {
                $sum -= $A[$i][$j] * $x[$j];
            }
            $x[$i] = $sum / $A[$i][$i];
        }

        return $x;
    }
}
