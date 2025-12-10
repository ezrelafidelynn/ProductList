import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:8000/api",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

export default {
  // Get all books
  getAllBooks(page = 1, perPage = 9) {
    return api.get("/buku", {
      params: { page, per_page: perPage },
    });
  },

  // Get single book
  getBook(isbn) {
    return api.get(`/buku/${isbn}`);
  },

  // Create new book
  createBook(bookData) {
    return api.post("/buku", bookData);
  },

  // Update book
  updateBook(isbn, bookData) {
    return api.put(`/buku/${isbn}`, bookData);
  },

  // Delete book
  deleteBook(isbn) {
    return api.delete(`/buku/${isbn}`);
  },
};
