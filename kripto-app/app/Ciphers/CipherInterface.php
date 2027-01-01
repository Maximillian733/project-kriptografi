<?php
declare(strict_types=1);

interface CipherInterface
{
    /**
     * @return array{output:string, input:string, keyInfo:string, extra:array}
     *         input  = masukan setelah dinormalisasi
     *         extra  = data visualisasi (matriks, bigram, dll.)
     */
    public function process(string $data, array $key, bool $decrypt): array;
}
