<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Address;
use App\Models\category;
use App\Models\products;
use App\Models\students;
use App\Models\courses;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user-address', function () {

    $user = User::create([
        'name' => 'iris claire',
        'email' => 'irisclaire@gmail.com',
        'password' => 'password',
    ]);

    //create address usign relationship
    $user->address()->create([
        'street' => 'Zone iii',
        'city' => 'Bulan',
        'zip_code' => '4703',
    ]);
});

Route::get('/show-user-address', function (){

    $user = User::first();

    echo "User Name: " . $user->name . "<br>";
    echo "Street: " . $user->address->street . "<br>";
    echo "City: " . $user->address->city . "<br>";
    echo "Zip Code: " . $user->address->zip_code;

});

Route::get('show-address-user', function (){

    $address = Address::first();

    echo "Street: " . $address->street . "<br>";
    echo "resident name': " . $address->user->name . "<br>";

});

Route::get('/category-products', function () {

    //create category
    $category = category::create([
        'name' => 'Electronics',
    ]);

    //create products using relationship
    $category->products()->createMany([
        [
            'name' => 'Smartphone',
            'price' => 699.99,
            'description' => 'A high-end smartphone with a sleek design.',
        ],
        [
            'name' => 'Laptop',
            'price' => 1299.99,
            'description' => 'A powerful laptop for work and gaming.',
        ]
    ]);
});

Route::get('/show-category-products', function () {

    $category = category::where('name', 'Electronics')->first();

    echo "<h3>Products in Electonics: </h3><br>";

    foreach ($category->products as $product) {
        echo "Product Name: " . $product->name . "<br>";
    }
});

Route::get('/show-product-category', function () {

    $product = products::find(1);

    echo "Product: " . $product->name . "<br>";
    echo "Category: " . $product->category->name . "<br>";


});

Route::get('/student-courses', function () {

    //create student
    $student = students::create([
        'name' => 'Iris Claire',
        'student_id' => '23161911',
    ]);

    //create courses
    $course = courses::create([
        'title' => 'Mathematics',
        'course_code' => 'MATH101',
    ]);

    // enroll student with grade
    $student->courses()->attach($course->id, [
        'grade' => '1.25'
    ]);

    // retrieve student courses
    $student = students::first();

    foreach($student->courses as $course){
        echo $course->title . " - Grade: " . $course->pivot->grade . "<br>";
    }

    // update grade
    $student->courses()->updateExistingPivot($course->id, [
        'grade' => '1.00'
    ]);

    // detach student
    $student->courses()->detach($course->id);

});


Route::get('/update-grade', function(){

    $student = students::first();
    $course = courses::first();

    // Update grade in pivot table
    $student->courses()->updateExistingPivot($course->id, [
        'grade' => '1.00'
    ]);

    return "Grade updated successfully!";
});
