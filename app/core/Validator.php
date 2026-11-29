<?php
class Validator
{
    private array $errors = [];

    public function required(string $field, $value, string $label): self
    {
        if (trim((string)$value) === '') $this->errors[$field] = "$label wajib diisi";
        return $this;
    }
    // TODO: email(), minLength(), date(), timeRange(), numeric(), dll

    public function fails(): bool { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }
}
