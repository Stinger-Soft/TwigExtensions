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

use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\TestCase;
use StingerSoft\DoctrineCommons\Utils\DoctrineFunctions;
use Symfony\Contracts\Translation\TranslatorInterface;

class DoctrineExtensionsTest extends TestCase {

	public function testGetFilters(): void {
		$extension = new DoctrineExtensions();
		$this->assertCount(2, $extension->getFilters());
		$this->assertContainsOnlyInstancesOf('Twig\TwigFilter', $extension->getFilters());
	}

	public function testGetEntityIconWODoctrineFunctions(): void {
		$extension = new DoctrineExtensions();
		// first lets test with a class, that does NOT have the defined method 'getEntityIcon'
		$icon = $extension->entityIconFilter(new \stdClass());
		$this->assertNull($icon);

		// now again, WITH a purpose given
		$icon = $extension->entityIconFilter(new \stdClass(), "purpose");
		$this->assertNull($icon);

		// now lets test with a class, that DOES have the defined method 'getEntityIcon'
		$icon = $extension->entityIconFilter($this->getClassMock());
		$this->assertNull($icon);

		// now again, WITH a purpose given
		$icon = $extension->entityIconFilter($this->getClassMock(), "purpose");
		$this->assertNull($icon);
	}

	public function testGetEntityIconWDoctrineFunctions(): void {
		$extension = new DoctrineExtensions();
		$extension->setDoctrineFunctions(new DoctrineFunctions($this->createStub(ManagerRegistry::class), $this->createStub(TranslatorInterface::class)));
		$icon = $extension->entityIconFilter(new \stdClass());
		$this->assertNull($icon);
		$icon = $extension->entityIconFilter(new \stdClass(), "purpose");
		$this->assertNull($icon);

		$icon = $extension->entityIconFilter($this->getClassMock());
		$this->assertNotNull($icon);
		$this->assertEquals("icon", $icon);

		$icon = $extension->entityIconFilter($this->getClassMock(), "purpose");
		$this->assertNotNull($icon);
		$this->assertEquals("purpose", $icon);
	}

	private function getClassMock(): object {
		return new class {
			public function getEntityIcon(?string $purpose = null): string {
				return $purpose ?? 'icon';
			}
		};
	}
}
