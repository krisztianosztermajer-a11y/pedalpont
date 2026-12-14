<?php

return [
    'required' => 'A(z) :attribute megadása kötelező.',
    'email' => 'A(z) :attribute nem érvényes e-mail cím.',
    'unique' => 'Ezzel az e-mail címmel már létezik fiók.',
    'integer' => 'A(z) :attribute egész szám kell legyen.',
    'string' => 'A(z) :attribute szöveg kell legyen.',
    'image' => 'A(z) :attribute képfájl kell legyen.',
    'mimes' => 'A(z) :attribute csak JPG, PNG, WEBP vagy GIF lehet.',
    'in' => 'A(z) :attribute értéke érvénytelen.',
    'uploaded' => 'A(z) :attribute feltöltése nem sikerült.',
    'min' => [
        'numeric' => 'A(z) :attribute legalább :min lehet.',
        'string' => 'A(z) :attribute legalább :min karakter hosszú legyen.',
    ],
    'max' => [
        'numeric' => 'A(z) :attribute legfeljebb :max lehet.',
        'file' => 'A(z) :attribute legfeljebb :max kilobájt lehet.',
        'string' => 'A(z) :attribute legfeljebb :max karakter hosszú lehet.',
    ],
    'attributes' => [
        'name' => 'név', 'email' => 'e-mail cím', 'phone' => 'telefonszám', 'password' => 'jelszó',
        'postal_code' => 'irányítószám', 'city' => 'település', 'address' => 'cím', 'note' => 'megjegyzés',
        'payment_method' => 'fizetési mód', 'category' => 'kategória', 'sku' => 'cikkszám', 'price' => 'ár',
        'stock' => 'készlet', 'description' => 'leírás', 'image' => 'termékkép', 'status' => 'állapot',
        'quantity' => 'mennyiség',
    ],
];
