<template>
  <div class="app-container">
    <div class="content-wrapper">
      <h1 class="page-title">Product List</h1>

      <!-- Search and Controls -->
      <div class="controls-row">
        <div class="search-section">
          <label class="search-label">Search:</label>
          <input
            type="text"
            v-model="searchQuery"
            @input="handleSearch"
            placeholder="Search by product name or category"
            class="search-input"
          />
        </div>

        <div class="sort-section">
          <div class="sort-group">
            <label class="sort-label">Sort By:</label>
            <select v-model="sortBy" @change="handleSort" class="sort-select">
              <option value="default">Default</option>
              <option value="judul">Product Name</option>
              <option value="pengarang">Category</option>
              <option value="tahun">Price</option>
            </select>
          </div>

          <div class="sort-group">
            <label class="sort-label">Order:</label>
            <select
              v-model="sortOrder"
              @change="handleSort"
              class="sort-select"
            >
              <option value="asc">Ascending</option>
              <option value="desc">Descending</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="loading">Loading...</div>

      <!-- Error State -->
      <div v-else-if="error" class="error">
        {{ error }}
        <button @click="fetchBooks" class="btn btn-retry">Try Again</button>
      </div>

      <!-- Products Table -->
      <div v-else class="table-container">
        <table class="products-table">
          <thead>
            <tr class="table-header">
              <th class="col-no">NO</th>
              <th class="col-product">PRODUCT</th>
              <th class="col-category">CATEGORY</th>
              <th class="col-price">PRICE</th>
              <th class="col-stock">STOCK</th>
              <th class="col-created">CREATED AT</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(book, index) in books"
              :key="book.isbn"
              class="table-row"
            >
              <td class="col-no">
                {{
                  (pagination.currentPage - 1) * pagination.perPage + index + 1
                }}
              </td>
              <td class="col-product">{{ book.judul }}</td>
              <td class="col-category">{{ book.pengarang }}</td>
              <td class="col-price">Rp {{ formatPrice(book.isbn) }}</td>
              <td class="col-stock">{{ getRandomStock() }}</td>
              <td class="col-created">{{ formatDate(book.tahun) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="!loading && books.length === 0" class="empty-state">
        <p>No products found.</p>
      </div>

      <!-- Pagination -->
      <div v-if="!loading && books.length > 0" class="pagination-container">
        <div class="pagination-info">
          Showing {{ (pagination.currentPage - 1) * pagination.perPage + 1 }} to
          {{
            Math.min(
              pagination.currentPage * pagination.perPage,
              pagination.total
            )
          }}
          of {{ pagination.total }} products
        </div>

        <div class="pagination-controls">
          <button
            @click="changePage(1)"
            :disabled="pagination.currentPage === 1"
            class="pagination-btn"
          >
            First
          </button>

          <button
            @click="changePage(pagination.currentPage - 1)"
            :disabled="pagination.currentPage === 1"
            class="pagination-btn"
          >
            Previous
          </button>

          <span class="page-numbers">
            <button
              v-for="page in getVisiblePages()"
              :key="page"
              @click="changePage(page)"
              :class="[
                'pagination-btn',
                { active: page === pagination.currentPage },
              ]"
            >
              {{ page }}
            </button>
          </span>

          <button
            @click="changePage(pagination.currentPage + 1)"
            :disabled="pagination.currentPage === pagination.lastPage"
            class="pagination-btn"
          >
            Next
          </button>

          <button
            @click="changePage(pagination.lastPage)"
            :disabled="pagination.currentPage === pagination.lastPage"
            class="pagination-btn"
          >
            Last
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from "./services/api.js";

export default {
  name: "App",
  data() {
    return {
      books: [],
      loading: false,
      error: null,
      searchQuery: "",
      sortBy: "default",
      sortOrder: "asc",
      pagination: {
        currentPage: 1,
        lastPage: 1,
        perPage: 10,
        total: 0,
      },
    };
  },
  mounted() {
    this.fetchBooks();
  },
  methods: {
    async fetchBooks(page = 1) {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.getAllBooks(page, this.pagination.perPage);
        this.books = response.data.data;
        this.pagination = {
          currentPage: response.data.current_page,
          lastPage: response.data.last_page,
          perPage: response.data.per_page,
          total: response.data.total,
        };
      } catch (err) {
        this.error =
          "Gagal memuat data buku. Pastikan backend Laravel berjalan di http://localhost:8000";
        console.error("Error fetching books:", err);
      } finally {
        this.loading = false;
      }
    },

    changePage(page) {
      if (page >= 1 && page <= this.pagination.lastPage) {
        this.fetchBooks(page);
      }
    },

    handleSearch() {
      // Reset to first page when searching
      this.fetchBooks(1);
    },

    handleSort() {
      // Reset to first page when sorting
      this.fetchBooks(1);
    },

    formatPrice(isbn) {
      // Generate price based on ISBN for demo
      const basePrice = parseInt(isbn.slice(-3)) || 100;
      return (basePrice * 100).toLocaleString();
    },

    getRandomStock() {
      // Generate random stock for demo
      return Math.floor(Math.random() * 100) + 1;
    },

    formatDate(year) {
      // Format date based on year
      const date = new Date(
        year,
        Math.floor(Math.random() * 12),
        Math.floor(Math.random() * 28) + 1
      );
      return date.toISOString().slice(0, 19).replace("T", " ");
    },

    getVisiblePages() {
      const current = this.pagination.currentPage;
      const last = this.pagination.lastPage;
      const pages = [];

      // Show max 5 pages
      let start = Math.max(1, current - 2);
      let end = Math.min(last, start + 4);

      if (end - start < 4) {
        start = Math.max(1, end - 4);
      }

      for (let i = start; i <= end; i++) {
        pages.push(i);
      }

      return pages;
    },
  },
};
</script>

<style scoped>
.app-container {
  min-height: 100vh;
  padding: 20px;
  background-color: #f5f5f5;
}

.content-wrapper {
  max-width: 1200px;
  margin: 0 auto;
  background-color: white;
  padding: 25px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.page-title {
  font-size: 24px;
  font-weight: bold;
  color: #333;
  margin-bottom: 20px;
}

/* Controls Row */
.controls-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 20px;
  gap: 20px;
}

.search-section {
  display: flex;
  flex-direction: column;
  gap: 5px;
  flex: 1;
  max-width: 400px;
}

.search-label {
  font-size: 14px;
  font-weight: 500;
  color: #333;
}

.search-input {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.search-input:focus {
  outline: none;
  border-color: #4caf50;
}

.sort-section {
  display: flex;
  gap: 20px;
  align-items: flex-end;
}

.sort-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.sort-label {
  font-size: 14px;
  font-weight: 500;
  color: #333;
}

.sort-select {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  background-color: white;
}

.sort-select:focus {
  outline: none;
  border-color: #4caf50;
}

/* Table Styles */
.table-container {
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
  margin-bottom: 20px;
}

.products-table {
  width: 100%;
  border-collapse: collapse;
  background-color: white;
}

.table-header {
  background-color: #4caf50;
  color: white;
}

.table-header th {
  padding: 12px 15px;
  text-align: left;
  font-weight: 600;
  font-size: 12px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

.col-no {
  width: 60px;
  text-align: center !important;
}

.col-product {
  width: 25%;
}

.col-category {
  width: 15%;
}

.col-price {
  width: 15%;
  text-align: right !important;
}

.col-stock {
  width: 10%;
  text-align: center !important;
}

.col-created {
  width: 20%;
}

.table-row {
  border-bottom: 1px solid #e0e0e0;
  transition: background-color 0.2s;
}

.table-row:hover {
  background-color: #f9f9f9;
}

.table-row:nth-child(even) {
  background-color: #fafafa;
}

.table-row:nth-child(even):hover {
  background-color: #f5f5f5;
}

.table-row td {
  padding: 12px 15px;
  font-size: 14px;
  color: #333;
}

/* Loading & Error States */
.loading,
.error {
  text-align: center;
  padding: 40px 20px;
  color: #666;
  font-size: 16px;
}

.error {
  color: #f44336;
}

.btn-retry {
  margin-top: 10px;
  padding: 8px 16px;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

.btn-retry:hover {
  background-color: #45a049;
}

.empty-state {
  text-align: center;
  padding: 40px 20px;
  color: #666;
  font-size: 16px;
}

/* Pagination */
.pagination-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 20px;
}

.pagination-info {
  color: #666;
  font-size: 14px;
}

.pagination-controls {
  display: flex;
  gap: 5px;
  align-items: center;
}

.pagination-btn {
  padding: 6px 12px;
  border: 1px solid #ddd;
  background-color: white;
  color: #333;
  cursor: pointer;
  border-radius: 4px;
  font-size: 14px;
  transition: all 0.2s;
}

.pagination-btn:hover:not(:disabled) {
  background-color: #4caf50;
  color: white;
  border-color: #4caf50;
}

.pagination-btn:disabled {
  color: #ccc;
  cursor: not-allowed;
  background-color: #f9f9f9;
}

.pagination-btn.active {
  background-color: #4caf50;
  color: white;
  border-color: #4caf50;
}

.page-numbers {
  display: flex;
  gap: 2px;
  margin: 0 10px;
}

/* Responsive */
@media (max-width: 768px) {
  .controls-row {
    flex-direction: column;
    align-items: stretch;
  }

  .sort-section {
    justify-content: flex-start;
  }

  .pagination-container {
    flex-direction: column;
    gap: 15px;
  }

  .table-container {
    overflow-x: auto;
  }
}
</style>
