<?php

test('csr policy page renders successfully', function (): void {
    $this->get(route('csr-policy'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('frontend/legal/csr-policy')
        );
});

test('annual return pdf linked on the csr policy page exists', function (): void {
    expect(public_path('documents/annual-return-fy-2025-26.pdf'))->toBeFile();
});
