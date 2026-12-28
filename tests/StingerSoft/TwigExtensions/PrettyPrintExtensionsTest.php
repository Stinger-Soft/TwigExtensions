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
use Symfony\Contracts\Translation\TranslatorInterface;

class PrettyPrintExtensionsTest extends TestCase {

	private function mockTranslator(): TranslatorInterface {
		$translator = $this->createStub(TranslatorInterface::class);
		$translator->method('trans')->willReturnCallback(static fn(string $id, array $parameters): string => $id . json_encode($parameters));
		return $translator;
	}

	public function testGetFunctions(): void {
		$extension = new PrettyPrintExtensions($this->mockTranslator());
		$this->assertCount(2, $extension->getFilters());
		$this->assertContainsOnlyInstancesOf('Twig\TwigFilter', $extension->getFilters());
	}

	public function testHumanizeTimeDiff(): void {
		$extension = new PrettyPrintExtensions($this->mockTranslator());
		$result = $extension->humanizeTimeDiffFilter(new \DateTime('2020-01-01 10:00'), new \DateTime('2020-01-01 12:00'));
		$this->assertStringContainsString('time.diff', $result);
		$this->assertStringContainsString('time.hours', $result);
	}

	public function testHumanizeFileSize(): void {
		$extension = new PrettyPrintExtensions($this->mockTranslator());
		$this->assertStringContainsString('2', $extension->humanizeFileSizeFilter(2048));
	}
}
