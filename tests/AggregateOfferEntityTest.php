<?php

declare(strict_types=1);

namespace JDZ\JsonLd\Tests;

use PHPUnit\Framework\TestCase;
use JDZ\JsonLd\AggregateOfferEntity;
use JDZ\JsonLd\OfferEntity;

class AggregateOfferEntityTest extends TestCase
{
    public function testMake(): void
    {
        $agg = new AggregateOfferEntity();
        $result = $agg->make('10.00', '99.99', 'EUR', 5);

        $this->assertEquals('10.00', $agg->get('lowPrice'));
        $this->assertEquals('99.99', $agg->get('highPrice'));
        $this->assertEquals('EUR', $agg->get('priceCurrency'));
        $this->assertEquals('5', $agg->get('offerCount'));
        $this->assertIsArray($agg->json['offers']);
        $this->assertSame($agg, $result);
    }

    public function testAddOfferItem(): void
    {
        $agg = new AggregateOfferEntity();
        $agg->make('10', '50', 'USD', 2);

        $offer = new OfferEntity();
        $offer->make('25.00', 'USD');

        $result = $agg->addOfferItem($offer);

        $this->assertCount(1, $agg->json['offers']);
        $this->assertSame($agg, $result);
    }

    public function testValidateCalculatesPricesFromOffers(): void
    {
        $agg = new AggregateOfferEntity();
        $agg->init();

        $offer1 = new OfferEntity();
        $offer1->make('10.00', 'EUR');
        $agg->addOfferItem($offer1);

        $offer2 = new OfferEntity();
        $offer2->make('30.00', 'EUR');
        $agg->addOfferItem($offer2);

        $offer3 = new OfferEntity();
        $offer3->make('20.00', 'EUR');
        $agg->addOfferItem($offer3);

        $agg->validate();

        $this->assertEquals('10.00', $agg->get('lowPrice'));
        $this->assertEquals('30.00', $agg->get('highPrice'));
        $this->assertEquals('EUR', $agg->get('priceCurrency'));
        $this->assertEquals(3, $agg->get('offerCount'));
    }

    public function testValidateDoesNotOverrideExplicitValues(): void
    {
        $agg = new AggregateOfferEntity();
        $agg->make('5.00', '100.00', 'GBP', 10);

        $offer = new OfferEntity();
        $offer->make('25.00', 'GBP');
        $agg->addOfferItem($offer);

        $agg->validate();

        $this->assertEquals('5.00', $agg->get('lowPrice'));
        $this->assertEquals('100.00', $agg->get('highPrice'));
        $this->assertEquals('GBP', $agg->get('priceCurrency'));
        $this->assertEquals('10', $agg->get('offerCount'));
    }

    /** 1.1.0: prices compare as numbers, a decimal comma included ('9,90' was above '12,90') */
    public function testValidateComparesPricesAsNumbers(): void
    {
        $agg = (new AggregateOfferEntity())->init();
        $agg->addOfferItem((new OfferEntity())->make('9,90', 'EUR'));
        $agg->addOfferItem((new OfferEntity())->make('12,90', 'EUR'));
        $agg->addOfferItem((new OfferEntity())->make('100', 'EUR'));
        $agg->validate();

        $this->assertSame(['9,90', '100'], [$agg->get('lowPrice'), $agg->get('highPrice')]);
    }

    /** 1.1.0: an offer without a price is left out (it made both bounds disappear) */
    public function testValidateSkipsAnOfferWithoutPrice(): void
    {
        $agg = (new AggregateOfferEntity())->init();
        $agg->addOfferItem((new OfferEntity())->make('5', 'EUR'));
        $agg->addOfferItem((new OfferEntity())->make('', 'EUR'));
        $agg->addOfferItem((new OfferEntity())->make('8', 'EUR'));
        $agg->validate();

        $this->assertSame(['5', '8', 'EUR', 3], [$agg->get('lowPrice'), $agg->get('highPrice'), $agg->get('priceCurrency'), $agg->get('offerCount')]);
    }

    /** 1.1.0: an aggregate with no offer validates (a warning, then a TypeError) */
    public function testValidateWithoutOffers(): void
    {
        $agg = (new AggregateOfferEntity())->validate();

        $this->assertSame(0, $agg->get('offerCount'));
        $this->assertFalse($agg->has('lowPrice'));
    }

    public function testInit(): void
    {
        $agg = new AggregateOfferEntity();
        $result = $agg->init();

        $this->assertIsArray($agg->json['offers']);
        $this->assertEmpty($agg->json['offers']);
        $this->assertSame($agg, $result);
    }

    /** 2.0.0: the count is an integer in both cases, and may be left to validate() */
    public function testTheCountOfMakeIsOptional(): void
    {
        $agg = (new AggregateOfferEntity())->make('5', '9', 'EUR');
        $agg->addOfferItem((new OfferEntity())->make('5', 'EUR'))->addOfferItem((new OfferEntity())->make('9', 'EUR'));

        $this->assertFalse($agg->has('offerCount'));
        $this->assertSame(2, $agg->validate()->get('offerCount'));
        $this->assertSame(40, $agg->make('5', '9', 'EUR', 40)->validate()->get('offerCount'));
        // null again: counted again
        $this->assertSame(2, $agg->make('5', '9', 'EUR')->validate()->get('offerCount'));
    }
}
