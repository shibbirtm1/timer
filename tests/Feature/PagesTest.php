<?php

test('guests can view the landing page', function () {
    $this->get('/')->assertOk();
});

test('guests can view the timer page', function () {
    $this->get('/timer')->assertOk();
});
