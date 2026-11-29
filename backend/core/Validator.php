<?php
final class Validator {
    private array $data;
    private array $errors = [];

    public function __construct(array $data) { $this->data = $data; }

    public function required(string $f, ?string $label = null): self {
        $label = $label ?? $f;
        if (!isset($this->data[$f]) || trim((string)$this->data[$f]) === '') {
            $this->errors[$f] = "$label is required.";
        }
        return $this;
    }

    public function email(string $f, ?string $label = null): self {
        if (!empty($this->data[$f]) && !filter_var($this->data[$f], FILTER_VALIDATE_EMAIL))
            $this->errors[$f] = 'Enter a valid email address.';
        return $this;
    }

    public function phone(string $f, ?string $label = null): self {
        if (!empty($this->data[$f])) {
            $digits = preg_replace('/\s+/', '', $this->data[$f]);
            if (!preg_match('/^(\+?251|0)?[79]\d{8}$/', $digits))
                $this->errors[$f] = 'Enter a valid Ethiopian phone number (e.g. 09xx xxx xxx).';
        }
        return $this;
    }

    public function min(string $f, int $n, ?string $label = null): self {
        if (!empty($this->data[$f]) && mb_strlen($this->data[$f]) < $n)
            $this->errors[$f] = ($label ?? $f) . " must be at least $n characters.";
        return $this;
    }

    public function max(string $f, int $n, ?string $label = null): self {
        if (!empty($this->data[$f]) && mb_strlen($this->data[$f]) > $n)
            $this->errors[$f] = ($label ?? $f) . " must be at most $n characters.";
        return $this;
    }

    public function matches(string $f, string $other, ?string $label = null): self {
        if (($this->data[$f] ?? null) !== ($this->data[$other] ?? null))
            $this->errors[$f] = ($label ?? $f) . ' does not match.';
        return $this;
    }

    public function in(string $f, array $allowed, ?string $label = null): self {
        if (!empty($this->data[$f])) {
            $needle  = (string) $this->data[$f];
            $haystack = array_map('strval', $allowed);
            if (!in_array($needle, $haystack, true)) {
                $this->errors[$f] = 'Invalid ' . ($label ?? $f) . '.';
            }
        }
        return $this;
    }

    public function date(string $f, ?string $label = null): self {
        if (!empty($this->data[$f])) {
            $d = DateTime::createFromFormat('Y-m-d', $this->data[$f]);
            if (!$d || $d->format('Y-m-d') !== $this->data[$f])
                $this->errors[$f] = ($label ?? $f) . ' is not a valid date.';
        }
        return $this;
    }

    /**
     * Ensures the field contains ONLY letters and spaces (e.g., Names).
     * Rejects numbers and special characters (except hyphens and apostrophes).
     */
    public function alpha(string $f, ?string $label = null): self {
        if (!empty($this->data[$f])) {
            // \p{L} matches any unicode letter (English, Amharic, etc.)
            if (!preg_match('/^[\p{L}\s\-\']+$/u', $this->data[$f])) {
                $this->errors[$f] = ($label ?? $f) . ' must contain only letters. Numbers are not allowed.';
            }
        }
        return $this;
    }

    /**
     * Ensures the field contains ONLY numbers (e.g., Batch Year).
     * Rejects letters and spaces.
     */
    public function numeric(string $f, ?string $label = null): self {
        if (!empty($this->data[$f])) {
            if (!ctype_digit((string)$this->data[$f])) {
                $this->errors[$f] = ($label ?? $f) . ' must contain only numbers. Letters are not allowed.';
            }
        }
        return $this;
    }

    public function unique(string $f, string $table, string $column, ?int $exceptId = null): self {
        if (empty($this->data[$f])) return $this;
        $sql = "SELECT COUNT(*) FROM $table WHERE $column = ?";
        $p   = [$this->data[$f]];
        if ($exceptId) { $sql .= " AND id <> ?"; $p[] = $exceptId; }
        if ((int) Database::value($sql, $p) > 0)
            $this->errors[$f] = 'This ' . $f . ' is already registered.';
        return $this;
    }

    public function fails(): bool { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }
    
    public function allMessages(): string {
        return implode(' · ', array_values($this->errors));
    }
}