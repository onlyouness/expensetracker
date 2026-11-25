<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AccessTest extends WebTestCase
{
    public function testLoginPageIsPublic(): void
    {
        $client = static::createClient();

        $client->request('GET', '/login');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('input[name="_username"]');
        $this->assertSelectorTextContains('button', 'Log in');
    }

    #[DataProvider('privatePages')]
    public function testPrivatePageRedirectsAnonymousToLogin(string $url): void
    {
        $client = static::createClient();

        $client->request('GET', $url);
        
        $this->assertResponseRedirects('/login');
    }

    public static function privatePages(): iterable
    {
        yield 'expenses' => ['/expense'];
        yield 'create-expense' => ['/expense/create'];
        yield 'incomes' => ['/income'];
        yield 'income-create' => ['/income/create'];
        yield 'dashboard' => ['/dashboard'];
        yield 'categories' => ['/category'];
    }
}
