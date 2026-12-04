<?php

namespace App\Tests\Controller;

use App\Entity\Image;
use App\Repository\ImageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ImageControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Image> $imageRepository */
    private EntityRepository $imageRepository;
    private string $path = '/image/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->imageRepository = $this->manager->getRepository(Image::class);

        foreach ($this->imageRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Image index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'image[path]' => 'Testing',
            'image[Question]' => 'Testing',
            'image[credit]' => 'Testing',
            'image[slideShows]' => 'Testing',
            'image[slides]' => 'Testing',
        ]);

        self::assertResponseRedirects('/image');

        self::assertSame(1, $this->imageRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Image();
        $fixture->setPath('My Title');
        $fixture->setQuestion('My Title');
        $fixture->setCredit('My Title');
        $fixture->setSlideShows('My Title');
        $fixture->setSlides('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Image');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Image();
        $fixture->setPath('Value');
        $fixture->setQuestion('Value');
        $fixture->setCredit('Value');
        $fixture->setSlideShows('Value');
        $fixture->setSlides('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'image[path]' => 'Something New',
            'image[Question]' => 'Something New',
            'image[credit]' => 'Something New',
            'image[slideShows]' => 'Something New',
            'image[slides]' => 'Something New',
        ]);

        self::assertResponseRedirects('/image');

        $fixture = $this->imageRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getPath());
        self::assertSame('Something New', $fixture[0]->getQuestion());
        self::assertSame('Something New', $fixture[0]->getCredit());
        self::assertSame('Something New', $fixture[0]->getSlideShows());
        self::assertSame('Something New', $fixture[0]->getSlides());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Image();
        $fixture->setPath('Value');
        $fixture->setQuestion('Value');
        $fixture->setCredit('Value');
        $fixture->setSlideShows('Value');
        $fixture->setSlides('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/image');
        self::assertSame(0, $this->imageRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}
