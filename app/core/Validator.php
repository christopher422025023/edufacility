<?php

class Validator
{
    // Menyimpan pesan error
    private array $errors = [];

    // Memeriksa input wajib diisi
    public function required(string $field, $value, string $label): self
    {
        if (trim((string)$value) == '') {
            $this->errors[$field] = "$label wajib diisi";
        }

        return $this;
    }

    // Memeriksa format email
    public function email(string $field, $value, string $label): self
    {
        if ($value != '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "$label tidak valid";
        }

        return $this;
    }

    // Memeriksa panjang minimal karakter
    public function minLength(string $field, $value, int $min, string $label): self
    {
        if ($value != '' && strlen($value) < $min) {
            $this->errors[$field] = "$label minimal $min karakter";
        }

        return $this;
    }

    // Memeriksa apakah input berupa angka
    public function numeric(string $field, $value, string $label): self
    {
        if ($value != '' && !is_numeric($value)) {
            $this->errors[$field] = "$label harus berupa angka";
        }

        return $this;
    }

    // Memeriksa apakah ada error
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    // Mengambil pesan error
    public function errors(): array
    {
        return $this->errors;
    }
}