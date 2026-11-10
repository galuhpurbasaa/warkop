<?php

test('registration page is closed for public access', function () {
    $this->get('/register')->assertNotFound();
});

test('users cannot register from public endpoint', function () {
    $this->post('/register', [])->assertNotFound();
    $this->assertGuest();
});