<?php

/*
 * This file is part of the Stinger Twig Extensions package.
 *
 * (c) Oliver Kotte <oliver.kotte@stinger-soft.net>
 * (c) Florian Meyer <florian.meyer@stinger-soft.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace StingerSoft\TwigExtensions;

use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

class StringExtensionsTest extends TestCase {

	public function testGetFunctions(): void {
		$extension = new StringExtensions();
		$this->assertCount(5, $extension->getFilters());
		$this->assertContainsOnlyInstancesOf('Twig\TwigFilter', $extension->getFilters());
	}

	/**
	 * Runs the filters through Twig, as templates do
	 */
	public function testFiltersInTemplate(): void {
		$twig = new Environment(new ArrayLoader(array(
			'test' => "{{ 'ab'|repeat(2) }} {{ 'foo'|ucfirst }} {{ 'foo_bar'|camelize }} {{ 'a foo'|highlight('foo')|raw }} {{ 'Foo Bar'|initials }}"
		)));
		$twig->addExtension(new StringExtensions());
		$this->assertSame('abab Foo fooBar a <em>foo</em> FB', $twig->render('test'));
	}
}
