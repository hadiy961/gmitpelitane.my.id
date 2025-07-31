#!/bin/bash

# Script untuk push ke GitHub
# Ganti YOUR_GITHUB_TOKEN dengan token yang didapat dari GitHub

echo "Pushing GMIT Pelita project to GitHub..."
echo "Repository: https://github.com/vedivediana/gmitpelitane.my.id"
echo ""
echo "Pastikan Anda sudah:"
echo "1. Membuat repository 'gmitpelitane.my.id' di GitHub"
echo "2. Mendapatkan Personal Access Token dari GitHub"
echo ""

read -p "Masukkan GitHub Personal Access Token: " -s token
echo ""

# Setup git credential dengan token
cd /var/www/gmit_pelita
sudo -u apache git remote set-url origin https://$token@github.com/vedivediana/gmitpelitane.my.id.git

# Push ke GitHub
echo "Pushing to GitHub..."
sudo -u apache git push -u origin main

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ SUCCESS! Project berhasil di-push ke GitHub"
    echo "Repository: https://github.com/vedivediana/gmitpelitane.my.id"
    echo ""
    echo "File yang sudah di-push:"
    echo "- Laravel application dengan semua fitur"
    echo "- Sistem notifikasi lengkap"
    echo "- Database migrations"
    echo "- Frontend dengan Tailwind CSS"
    echo "- Email notification system"
    echo "- Role-based permissions"
else
    echo ""
    echo "❌ ERROR! Gagal push ke GitHub"
    echo "Periksa:"
    echo "1. Repository sudah dibuat di GitHub?"
    echo "2. Token valid dan punya akses repo?"
    echo "3. Network connection OK?"
fi
