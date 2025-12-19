<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cars Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px;
        }
        .form-section, .search-section, .results-section {
            margin-bottom: 40px;
        }
        .section-title {
            font-size: 1.5rem;
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input[type="text"], input[type="search"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="search"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            margin-left: 10px;
        }
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }
        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .car-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .car-card h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .car-card p {
            font-size: 1rem;
            opacity: 0.9;
        }
        .car-card .car-id {
            font-size: 0.9rem;
            opacity: 0.7;
            margin-top: 10px;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 1.2rem;
        }
        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }
            .header h1 {
                font-size: 1.8rem;
            }
            .cars-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 Cars Management System</h1>
            <p>Add and search cars by category</p>
        </div>

        <div class="content">
            <!-- Message Area -->
            <div id="message" class="message"></div>

            <!-- Add Car Form -->
            <div class="form-section">
                <h2 class="section-title">Add New Car</h2>
                <form id="carForm">
                    <div class="form-group">
                        <label for="car_name">Car Name</label>
                        <input type="text" id="car_name" name="car_name" placeholder="e.g., Toyota Camry" required>
                    </div>
                    <div class="form-group">
                        <label for="car_category">Car Category</label>
                        <input type="text" id="car_category" name="car_category" placeholder="e.g., Sedan, SUV, Sports" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Car</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </form>
            </div>

            <!-- Search by Category -->
            <div class="search-section">
                <h2 class="section-title">Search Cars by Category</h2>
                <div class="form-group">
                    <label for="search_category">Category Name</label>
                    <input type="search" id="search_category" name="search_category" placeholder="Enter category to search">
                </div>
                <button id="searchBtn" class="btn btn-primary">Search</button>
            </div>

            <!-- Results Section -->
            <div class="results-section">
                <h2 class="section-title">Search Results</h2>
                <div id="loading" class="loading" style="display: none;">Loading...</div>
                <div id="results" class="cars-grid"></div>
            </div>
        </div>
    </div>

    <script>
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Show message function
        function showMessage(message, type = 'success') {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = `message ${type}`;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }

        // Handle form submission
        document.getElementById('carForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                car_name: document.getElementById('car_name').value,
                car_category: document.getElementById('car_category').value
            };

            try {
                const response = await fetch('{{ route("cars.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showMessage(data.message, 'success');
                    document.getElementById('carForm').reset();
                } else {
                    showMessage(data.message || 'Error adding car', 'error');
                }
            } catch (error) {
                showMessage('Network error. Please try again.', 'error');
                console.error('Error:', error);
            }
        });

        // Handle search
        document.getElementById('searchBtn').addEventListener('click', async () => {
            const category = document.getElementById('search_category').value.trim();
            
            if (!category) {
                showMessage('Please enter a category name', 'error');
                return;
            }

            const loadingDiv = document.getElementById('loading');
            const resultsDiv = document.getElementById('results');
            
            loadingDiv.style.display = 'block';
            resultsDiv.innerHTML = '';

            try {
                const response = await fetch(`{{ route("cars.by-category") }}?category=${encodeURIComponent(category)}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await response.json();
                loadingDiv.style.display = 'none';

                if (response.ok && data.success) {
                    if (data.cars.length > 0) {
                        resultsDiv.innerHTML = data.cars.map(car => `
                            <div class="car-card">
                                <h3>${car.car_name}</h3>
                                <p><strong>Category:</strong> ${car.car_category}</p>
                                <p class="car-id">ID: ${car.id}</p>
                            </div>
                        `).join('');
                        showMessage(`Found ${data.cars.length} car(s) in category "${category}"`, 'success');
                    } else {
                        resultsDiv.innerHTML = '<div class="no-results">No cars found in this category</div>';
                        showMessage(`No cars found in category "${category}"`, 'error');
                    }
                } else {
                    showMessage(data.message || 'Error fetching cars', 'error');
                    resultsDiv.innerHTML = '<div class="no-results">Error loading results</div>';
                }
            } catch (error) {
                loadingDiv.style.display = 'none';
                showMessage('Network error. Please try again.', 'error');
                console.error('Error:', error);
                resultsDiv.innerHTML = '<div class="no-results">Error loading results</div>';
            }
        });

        // Allow search on Enter key
        document.getElementById('search_category').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                document.getElementById('searchBtn').click();
            }
        });
    </script>
</body>
</html>
