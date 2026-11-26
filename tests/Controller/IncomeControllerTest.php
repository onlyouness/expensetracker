<?php

namespace App\Tests\Controller;

use App\Entity\Income;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class IncomeControllerTest extends WebTestCase
{
    public function testUserSeesOnlyTheirOwnIncomes(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $alice = $this->createUser($em, 'alice@test.local');
        $bob = $this->createUser($em, 'bob@test.local');
        $this->createIncome($em, $alice, 'Alice salary', '2026-11-01');
        $this->createIncome($em, $bob, 'Bob salary', '2026-11-01');
        $em->flush();

        $client->loginUser($alice);
        $client->request('GET', '/income');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('h2', 'Alice salary');
        $this->assertAnySelectorTextNotContains('h2', 'Bob salary');
    }

    public function testNextLinkStaysOnTheIncomePage(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $alice = $this->createUser($em, 'alice@test.local');
        // TODO 2: a for loop that creates 11 incomes for Alice, one per day of November
        //         hint: sprintf('2026-11-%02d', $day) gives '2026-11-01' … '2026-11-11'
        for ($i = 1; $i <= 11; $i++) {
            $this->createIncome($em, $alice, "Income {$i}", sprintf('2026-11-%02d', $i));
        }

        $em->flush();

        $client->loginUser($alice);
        $client->request('GET', '/income?month=2026-11');
        $this->assertAnySelectorTextContains('nav', 'Page 1 of 2 (11 incomes)');

        // TODO 3: click the link whose text is 'Next'   (hint: $client->clickLink(…))
        $client->clickLink('Next');

        // TODO 4: assert the page is successful
        $this->assertResponseIsSuccessful();
        // TODO 5: assert the route is 'app_income_index'  (hint: assertRouteSame)
        $this->assertRouteSame('app_income_index');
        // TODO 6: assert the nav now says 'Page 2 of 2 (11 incomes)'
        $this->assertAnySelectorTextContains('nav','Page 2 of 2 (11 incomes)');
    }

    private function createUser(EntityManagerInterface $em, string $email): User
    {
        $user = (new User())->setEmail($email)->setPassword('not-used');
        $em->persist($user);

        return $user;
    }

    private function createIncome(EntityManagerInterface $em, User $owner, string $description, string $date): void
    {
        $income = (new Income())
            ->setDescription($description)
            ->setAmount('100.00')
            ->setReceivedAt(new \DateTimeImmutable($date))
            ->setOwner($owner);
        $em->persist($income);
    }
}
