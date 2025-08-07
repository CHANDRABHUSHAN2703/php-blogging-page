function confirmDelete(id) {
  if (confirm('Are you sure you want to delete this post?')) {
    window.location = 'manage_posts.php?delete=' + id;
  }
}