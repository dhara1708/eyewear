

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inventory - Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #f4f6f8;
      padding: 2rem;
    }

    h1 {
      text-align: center;
      margin-bottom: 2rem;
      color: #00b894;
    }

    .inventory-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      transform-style: preserve-3d;
      animation: dropFade 0.8s ease forwards;
    }

    .inventory-table th, .inventory-table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    .inventory-table th {
      background: #00cec9;
      color: #fff;
    }

    .inventory-table tr:hover {
      background: #f1f1f1;
      transform: scale(1.01);
      transition: 0.2s;
    }

    .search-box {
      max-width: 400px;
      margin: 0 auto 2rem auto;
      display: flex;
      justify-content: center;
    }

    .search-box input {
      padding: 0.7rem 1rem;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      font-size: 1rem;
    }

    @keyframes dropFade {
      from {
        opacity: 0;
        transform: translateY(-20px) rotateX(-10deg);
      }
      to {
        opacity: 1;
        transform: translateY(0) rotateX(0);
      }
    }
  </style>
</head>
<body>
  <h1>Inventory Dashboard</h1>
  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search products...">
  </div>
  <table class="inventory-table">
    <thead>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="inventoryData">
      <!-- Dynamic data from PHP will populate here -->
    </tbody>
  </table>
<script>
  document.addEventListener('DOMContentLoaded', () => {
  fetch('get_inventory.php')
    .then(res => {
      if (!res.ok) {
        throw new Error('Network response was not ok');
      }
      return res.json();
    })
    .then(data => {
      console.log("Fetched data:", data); // Log data to the console for debugging

      if (!data || data.length === 0) {
        document.getElementById('inventoryData').innerHTML = '<tr><td colspan="7">No products found</td></tr>';
        return;
      }

      const table = document.getElementById('inventoryData');
      data.forEach(item => {
        table.innerHTML += `
          <tr>
            <td><img src="${item.image}" alt="${item.name}" width="50"></td>
            <td>${item.name}</td>
            <td>${item.description}</td>
            <td>₹${item.price}</td>
            <td>${item.quantity}</td>
            <td>${item.status || 'Available'}</td>
            <td>
              <button onclick="editItem(${item.id})">Edit</button>
              <button onclick="deleteItem(${item.id})">Delete</button>
            </td>
          </tr>`;
      });
    })
    .catch(err => {
      console.error("Error fetching inventory:", err);
      document.getElementById('inventoryData').innerHTML = '<tr><td colspan="7">Failed to load data.</td></tr>';
    });
});

</script>

</body>
</html>
