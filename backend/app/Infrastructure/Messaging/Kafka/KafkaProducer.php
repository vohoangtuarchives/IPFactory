<?php

declare(strict_types=1);

namespace App\Infrastructure\Messaging\Kafka;

final readonly class KafkaProducer
{
    public function publish(string $topic, array $payload, string $key): void
    {
        // This is a framework-agnostic adapter stub. In Laravel 12, bind this service
        // to a real implementation backed by `ext-rdkafka` or a managed Kafka SDK.
        file_put_contents(
            __DIR__ . '/../../../../storage_kafka.log',
            json_encode([
                'topic' => $topic,
                'key' => $key,
                'payload' => $payload,
            ], JSON_THROW_ON_ERROR) . PHP_EOL,
            FILE_APPEND,
        );
    }
}
