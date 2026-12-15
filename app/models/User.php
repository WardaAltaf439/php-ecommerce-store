<?php
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $email, string $password): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );

        return $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function updateProfile(int $id, string $name, string $phone, string $address, string $city): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET name = :name, phone = :phone, address = :address, city = :city WHERE id = :id'
        );

        return $stmt->execute([
            'name'    => $name,
            'phone'   => $phone !== '' ? $phone : null,
            'address' => $address !== '' ? $address : null,
            'city'    => $city !== '' ? $city : null,
            'id'      => $id,
        ]);
    }

    // Checkout par "address save karein" ke liye (naam nahi badalta)
    public function saveAddress(int $id, string $phone, string $address, string $city): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET phone = :phone, address = :address, city = :city WHERE id = :id'
        );

        return $stmt->execute(['phone' => $phone, 'address' => $address, 'city' => $city, 'id' => $id]);
    }

    public function updatePassword(int $id, string $plainPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');

        return $stmt->execute([
            'password' => password_hash($plainPassword, PASSWORD_DEFAULT),
            'id'       => $id,
        ]);
    }
}
