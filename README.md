# IronPDF for C++ Landing Page

A pixel-perfect, dynamic landing page built with **CodeIgniter 4**, implementing the "IronPDF for C++ Beta Software Program" design.

## Project Overview
This project demonstrates a production-ready conversion of a Figma design into a functional web application. It features a fully dynamic content system where all text, links, and badges are managed through a central JSON data source, following a strict MVC architecture.

## Technology Stack
- **Framework**: [CodeIgniter 4.6](https://codeigniter.com/)
- **Backend**: PHP 8.1+
- **Frontend**: Vanilla HTML5, Modern CSS3 (Grid, Flexbox, Custom Properties)
- **Data Architecture**: JSON-driven content management
- **Fonts**: Montserrat (via Google Fonts)
- **Icons**: Optimized SVG assets

## Key Features
- **Dynamic Content**: All page content is fetched from `writable/data/content.json`.
- **Responsive Design**: Fluid layout that adapts seamlessly to desktop, tablet, and mobile devices.
- **Modern UI**: Implements glassmorphism, vibrant gradients, and premium typography.
- **Clean Assets**: Optimized image directory with 0 unused files.
- **SEO Optimized**: Semantic HTML5 tags, proper heading hierarchy, and meta-tagging.

## Setup & Installation

### 1. Prerequisites
- PHP 8.1 or higher
- Composer (for dependency management)
- Local Server (Apache/Nginx or built-in PHP server)

### 2. Installation
Clone the repository and navigate to the project root:
```bash
# Install dependencies
composer install
```

### 3. Running Locally
Using the built-in CodeIgniter CLI:
```bash
php spark serve
```
The application will be accessible at: `http://localhost:8080`

## Folder Structure
```text
├── app/
│   ├── Controllers/
│   │   └── Home.php         # Logic to fetch JSON data
│   ├── Views/
│   │   └── home.php         # Main semantic HTML template
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css    # Comprehensive responsive design
│   │   ├── images/          # Cleaned & optimized SVG assets
├── writable/
│   └── data/
│       └── content.json     # Single source of truth for text data
```

## Quality Assurance
A comprehensive test checklist is available in [QA_CHECKLIST.md](./QA_CHECKLIST.md), covering responsiveness, accessibility, and SEO validation.
