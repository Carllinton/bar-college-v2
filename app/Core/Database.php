<?php
declare(strict_types=1);
namespace BarCollege\Core;
use PDO;
use RuntimeException;
final class Database
{
    public readonly PDO $pdo;
    public function __construct(array $config)
    {
        if (!extension_loaded("pdo_mysql")) {
            throw new RuntimeException(
                "The pdo_mysql PHP extension is disabled. Enable extension=pdo_mysql in the active XAMPP php.ini and restart Apache.",
            );
        }

        $host = (string) $config["host"];
        $port = (int) $config["port"];
        // Only on a local XAMPP installation, try the most common alternate MySQL ports.
        // Production always uses its explicitly configured database endpoint.
        $local = getenv("APP_ENV") !== "production" &&
            in_array(strtolower($host), ["127.0.0.1", "localhost", "::1"], true);
        $ports = $local ? array_values(array_unique([$port, 3306, 3307, 3308])) : [$port];
        $lastError = null;

        foreach ($ports as $candidatePort) {
            try {
                $connection = new PDO(
                    sprintf(
                        "mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4",
                        $host,
                        $candidatePort,
                        $config["name"],
                    ),
                    $config["username"],
                    $config["password"],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::ATTR_TIMEOUT => 2,
                    ],
                );
                $connection->exec("SET SESSION sql_mode = 'STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION'");
                $this->pdo = $connection;
                return;
            } catch (\PDOException $error) {
                $lastError = $error;
                $mysqlCode = (int) ($error->errorInfo[1] ?? 0);
                // Retry local ports only for unavailable servers, unknown database
                // or mismatched credentials. Never retry application SQL errors.
                if (!$local || !in_array($mysqlCode, [2002, 2003, 1045, 1049], true)) {
                    throw $error;
                }
            }
        }
        throw $lastError ?? new RuntimeException("No accessible MySQL server found.");
    }
    public function all(string $sql, array $params = []): array
    {
        $q = $this->pdo->prepare($sql);
        $q->execute($params);
        return $q->fetchAll();
    }
    public function one(string $sql, array $params = []): ?array
    {
        return $this->all($sql, $params)[0] ?? null;
    }
    public function execute(string $sql, array $params = []): int
    {
        $q = $this->pdo->prepare($sql);
        $q->execute($params);
        return $q->rowCount();
    }
    // Advisory lock serializes this application's writes without DDL or LOCK TABLES privileges.
    // MyISAM has no rollback. Each workflow deliberately writes ONE row in ONE statement.
    public function write(callable $callback): mixed
    {
        $name = "bar-college:" . $this->pdo->query("SELECT DATABASE()")->fetchColumn();
        if ((int) $this->one("SELECT GET_LOCK(?, 5) AS acquired", [$name])["acquired"] !== 1) {
            throw new RuntimeException("Another update is in progress. Please try again.");
        }
        try {
            return $callback();
        } finally {
            $this->one("SELECT RELEASE_LOCK(?)", [$name]);
        }
    }
}
