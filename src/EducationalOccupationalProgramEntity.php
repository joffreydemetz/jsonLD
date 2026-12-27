<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org EducationalOccupationalProgram, identified by its URL (`@id`).
 */
class EducationalOccupationalProgramEntity extends Entity
{
    protected string $type = 'EducationalOccupationalProgram';

    public function make(string $url): static
    {
        $this->set('@id', $url);
        return $this;
    }

    public function setApplicationStartDate(string $applicationStartDate): static
    {
        $this->set('applicationStartDate', $applicationStartDate);
        return $this;
    }

    public function setApplicationDeadline(string $applicationDeadline): static
    {
        $this->set('applicationDeadline', $applicationDeadline);
        return $this;
    }
}
