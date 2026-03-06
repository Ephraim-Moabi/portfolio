<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input, textarea {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: bold;
            width: 100%;
            cursor: pointer;
        }
        button:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
        }
        .response {
            margin-top: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Create a New Product</h1>
        <form @submit.prevent="submitForm">
            <div>
                <label for="name">Name:</label>
                <input v-model="form.name" id="name" required>
            </div>
            <div>
                <label for="description">Description:</label>
                <textarea v-model="form.description" id="description" rows="3" required></textarea>
            </div>
            <div>
                <label for="price">Price:</label>
                <input v-model="priceInput" @blur="formatPrice" placeholder="R0,00" id="price">
            </div>
            <button type="submit">Create Product</button>
        </form>
        <div v-if="response" class="response">@{{ response }}</div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    form: { name: '', description: '', price: 'R0,00' },
                    response: ''
                }
            },
            computed: {
                priceInput: {
                    get() { return this.form.price; },
                    set(value) { this.form.price = value; }
                }
            },
            methods: {
                formatPrice() {
                    let value = this.form.price.replace(/[^\d]/g, '');
                    this.form.price = value ? 'R' + parseFloat(value) + ',00' : 'R0,00';
                },
                async submitForm() {
                    this.formatPrice();
                    try {
                        const res = await fetch('/api/products', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                name: this.form.name,
                                description: this.form.description,
                                price: this.form.price.replace(/[^\d.,]/g, '').replace(',', '.')
                            })
                        });
                        this.response = JSON.stringify(await res.json(), null, 2);
                    } catch (e) {
                        this.response = 'Error: ' + e.message;
                    }
                }
            }
        }).mount('#app');
    </script>
</body>
</html>
