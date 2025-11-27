<?php

namespace App\DDD\Domain;

use App\Models\User;
use App\Models\Blog;
use App\Models\Category;

interface IAdminRepository
{
   
    public function getAllUsers(): array;

  
    public function getAllWriters(): array;

 
    public function getUserByToken(string $userToken): ?User;


    public function getWriterByToken(string $userToken): ?User;

    public function deleteUser(User $user): bool;

    public function approveWriter(User $writer): User;

    public function deactivateWriter(User $writer): User;


    public function deleteWriter(User $writer): bool;


    public function rejectWriter(User $writer): bool;


    public function getAllBlogs(): array;


    public function getDashboardStats(): array;

    public function getAllCategories(): array;

    public function getCategoryByToken(string $categoryToken): ?Category;

    public function createCategory(string $categoryName): Category;

    public function updateCategory(Category $category, string $categoryName): Category;

    public function deleteCategory(Category $category): bool;

    public function deactivateCategory(Category $category): Category;

    public function activateCategory(Category $category): Category;
}

