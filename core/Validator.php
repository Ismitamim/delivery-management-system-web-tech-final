<?php
class Validator
{
    private array $errors = [];

    public function __construct(private array $data) {}

    public function required(string $f, string $label): self
    {
        if (trim($this->data[$f] ?? '') === '') $this->errors[$f] = "$label is required.";
        return $this;
    }

    public function name(string $f): self
    {
        $v = trim($this->data[$f] ?? '');
        if (!isset($this->errors[$f]) && !preg_match("/^[A-Za-z][A-Za-z .'-]{1,49}$/", $v))
            $this->errors[$f] = 'Name must be 2-50 letters (spaces, dot, dash allowed).';
        return $this;
    }

    public function email(string $f): self
    {
        if (!isset($this->errors[$f]) && !filter_var($this->data[$f] ?? '', FILTER_VALIDATE_EMAIL))
            $this->errors[$f] = 'Enter a valid email address.';
        return $this;
    }

    public function phone(string $f): self
    {
        if (!isset($this->errors[$f]) && !preg_match('/^01[3-9]\d{8}$/', $this->data[$f] ?? ''))
            $this->errors[$f] = 'Phone must be a valid 11-digit BD number (01XXXXXXXXX).';
        return $this;
    }

    public function password(string $f): self
    {
        $v = $this->data[$f] ?? '';
        if (!isset($this->errors[$f]) && (strlen($v) < 8 || !preg_match('/[A-Z]/', $v) || !preg_match('/[a-z]/', $v) || !preg_match('/\d/', $v)))
            $this->errors[$f] = 'Password needs 8+ characters with upper, lower case and a number.';
        return $this;
    }

    public function matches(string $f, string $other, string $msg): self
    {
        if (!isset($this->errors[$f]) && ($this->data[$f] ?? '') !== ($this->data[$other] ?? ''))
            $this->errors[$f] = $msg;
        return $this;
    }

    public function in(string $f, array $allowed, string $label): self
    {
        if (!isset($this->errors[$f]) && !in_array($this->data[$f] ?? '', $allowed, true))
            $this->errors[$f] = "Invalid $label.";
        return $this;
    }

    public function addError(string $f, string $msg): self { $this->errors[$f] = $msg; return $this; }
    public function fails(): bool { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }

    public static function image(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK) return 'Upload failed.';
        if ($file['size'] > 2 * 1024 * 1024) return 'Image must be under 2 MB.';
        $ok = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array(mime_content_type($file['tmp_name']), $ok, true)) return 'Only JPG, PNG or WEBP images allowed.';
        return null;
    }
}
