<?php

declare(strict_types=1);

namespace JDZ\JsonLd\Tests;

use PHPUnit\Framework\TestCase;
use JDZ\JsonLd\ImageObjectEntity;
use JDZ\JsonLd\OrganizationEntity;

class OrganizationEntityTest extends TestCase
{
    public function testMakeBasic(): void
    {
        $org = new OrganizationEntity();
        $result = $org->make('Acme Corp', 'https://acme.com', '');

        $this->assertEquals('Acme Corp', $org->get('name'));
        $this->assertEquals('https://acme.com', $org->get('url'));
        $this->assertFalse($org->has('logo'));
        $this->assertSame($org, $result);
    }

    /** 2.0.0: the logo is not read; setLogo() takes one with its size */
    public function testTheLogo(): void
    {
        $org = (new OrganizationEntity())->make('Acme', 'https://acme.com', 'https://acme.com/logo.png');
        $this->assertSame(['@type' => 'ImageObject', 'url' => 'https://acme.com/logo.png'], $org->get('logo')->json);

        $logo = (new ImageObjectEntity())->make('https://acme.com/logo.png', 200, 80);
        $this->assertSame($logo, $org->setLogo($logo)->get('logo'));
    }

    public function testMakeWithOptionalFields(): void
    {
        $org = new OrganizationEntity();
        $org->make('Acme', 'https://acme.com', '', 'info@acme.com', '+1234567890');

        $this->assertEquals('info@acme.com', $org->get('email'));
        $this->assertEquals('+1234567890', $org->get('telephone'));
    }
}
