<?php

use App\RedLetter\RedLetter;
use App\RedLetter\RedLetterRepository;

test('the facade resolves the repository', function () {
    expect(RedLetter::getFacadeRoot())->toBeInstanceOf(RedLetterRepository::class);
});

test('the footer shows matthew 1:23', function () {
    $this->get(route('home'))
        ->assertSee('“Behold, the virgin shall conceive and bear a son, and they shall call his name Immanuel”')
        ->assertSee('Matthew 1:23 ESV');
});

test('the footer shows the verse on error pages too', function () {
    $this->get('/does-not-exist')
        ->assertNotFound()
        ->assertSee('Matthew 1:23 ESV');
});
