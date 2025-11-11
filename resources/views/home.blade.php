<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Restaurant Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .restaurant-header {
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            color: #fff;
            padding: 2rem 0;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .restaurant-header h1 {
            font-weight: 700;
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .restaurant-header p {
            font-size: 1.2rem;
        }

        .category-btns .btn {
            transition: all 0.3s;
        }

        .category-btns .btn:hover {
            transform: scale(1.1);
        }

        .card-meal {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            background: #fffaf0;
        }

        .card-meal:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .card-meal img {
            height: 200px;
            object-fit: cover;
        }

        .card-body h5 {
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .card-body p {
            font-size: 0.95rem;
            color: #555;
        }

        .price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #e76f51;
        }

        .category-label {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .restaurant-footer {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .restaurant-footer p {
            margin: 0.5rem 0;
        }

        .btn-order {
            background-color: #e76f51;
            color: #fff;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 30px;
        }

        .btn-order:hover {
            background-color: #d55b3d;
            color: #fff;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="restaurant-header">
        <h1>Mostafa's Restaurant</h1>
        <p>Wanna eat something delicious?</p>
    </header>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- Categories -->
        <div class="text-center mb-5 category-btns">
            @foreach($categories as $category)
                <a href="{{ route('category.filter', $category->id) }}" class="btn btn-outline-dark m-1">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" class="btn btn-outline-secondary m-1">Show All</a>
        </div>

        <!-- Meals -->
        <div class="row g-4">
            @forelse($meals as $meal)
                <div class="col-md-4">
                    <div class="card card-meal h-100">
                        @if($meal->image)
                            <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="{{ route('meal.show', $meal->id) }}">{{ $meal->name }}</a>
                            </h5>
                            <p class="card-text mb-3">{{ Str::limit($meal->description, 100) }}</p>
                            <div class="mt-auto">
                                <p class="price mb-1">${{ number_format($meal->price, 2) }}</p>
                                <p class="category-label mb-0">Category: {{ $meal->category->name ?? '-' }}</p>
                            </div>
                            <a class="btn btn-order">Order Now</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No meals available for this category.</p>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="restaurant-footer">
        <p>&copy; 2025 MOSTAFA's Restaurant. All rights reserved.</p>
        <p>Egypt, Suez</p>
    </footer>

</body>

</html>