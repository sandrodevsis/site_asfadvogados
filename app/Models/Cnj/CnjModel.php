<?php

namespace App\Models\Cnj;

use App\Support\CnjSchema;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use IntlDateFormatter;

abstract class CnjModel extends Model
{
    public $timestamps = false;

    public function getTable(): string
    {
        $table = parent::getTable();

        if (str_contains($table, '.')) {
            return $table;
        }

        return CnjSchema::table($table);
    }

    protected function dateIso(mixed $value): ?string
    {
        return $this->toDateTime($value)?->format(DateTimeInterface::ATOM);
    }

    protected function dateLabel(mixed $value, string $pattern = "d 'de' MMM yyyy 'às' HH:mm", bool $relative = false): ?string
    {
        $dateTime = $this->toDateTime($value);

        if ($dateTime === null) {
            return null;
        }

        if ($relative) {
            return $this->relativeLabel($dateTime);
        }

        $formatter = new IntlDateFormatter(
            'pt_BR',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            $dateTime->getTimezone(),
            IntlDateFormatter::GREGORIAN,
            $pattern,
        );

        $label = $formatter->format($dateTime);

        return $label === false ? null : $label;
    }

    protected function toDateTime(mixed $value): ?DateTimeImmutable
    {
        if ($value instanceof DateTimeInterface) {
            return DateTimeImmutable::createFromInterface($value);
        }

        if (! is_string($value) || $value === '') {
            return null;
        }

        return new DateTimeImmutable($value);
    }

    protected function relativeLabel(DateTimeInterface $dateTime): string
    {
        $seconds = time() - $dateTime->getTimestamp();
        $future = $seconds < 0;
        $seconds = abs($seconds);

        [$amount, $unit] = match (true) {
            $seconds < 60 => [max(1, $seconds), 'segundo'],
            $seconds < 3600 => [(int) floor($seconds / 60), 'minuto'],
            $seconds < 86400 => [(int) floor($seconds / 3600), 'hora'],
            $seconds < 2592000 => [(int) floor($seconds / 86400), 'dia'],
            $seconds < 31536000 => [(int) floor($seconds / 2592000), 'mês'],
            default => [(int) floor($seconds / 31536000), 'ano'],
        };

        $plural = $amount === 1 ? $unit : match ($unit) {
            'mês' => 'meses',
            default => $unit.'s',
        };

        $phrase = $amount.' '.$plural;

        return $future ? 'em '.$phrase : 'há '.$phrase;
    }
}
