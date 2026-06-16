# groq_api_setup.py

import os
from groq import Groq

# Set GROQ_API_KEY di environment variable sistem Anda sebelum menjalankan skrip ini.
# Contoh (Linux/macOS): export GROQ_API_KEY="gsk_..."
# Contoh (Windows CMD): set GROQ_API_KEY=gsk_...
# Contoh (Windows PowerShell): $env:GROQ_API_KEY="gsk_..."

api_key = os.environ.get('GROQ_API_KEY')
if not api_key:
    raise EnvironmentError("GROQ_API_KEY tidak ditemukan. Set environment variable terlebih dahulu.")

klien = Groq(api_key=api_key)

def dapatkan_klien_groq():
    return klien
