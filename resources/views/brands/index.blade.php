<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إنسان - مقاطعة الشركات الداعمة للاحتلال</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Dark Theme (Default) */
            --primary-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --secondary-bg: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            --tertiary-bg: linear-gradient(135deg, #334155 0%, #475569 100%);
            --card-bg: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            --card-hover-bg: linear-gradient(135deg, #334155 0%, #475569 100%);
            --text-primary: #ffffff;
            --text-secondary: #e5e7eb;
            --text-muted: #d1d5db;
            --text-accent: #fbbf24;
            --border-color: rgba(255, 255, 255, 0.1);
            --border-accent: rgba(251, 191, 36, 0.4);
            --shadow-color: rgba(0, 0, 0, 0.4);
            --shadow-hover: rgba(0, 0, 0, 0.6);
            --nav-bg: rgba(30, 41, 59, 0.95);
            --footer-bg: #1f2937;
            --loss-bg: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            --stats-bg: linear-gradient(135deg, #1e293b 0%, #475569 100%);
            --input-bg: rgba(255, 255, 255, 0.1);
            --input-border: rgba(255, 255, 255, 0.2);
            --input-text: #ffffff;
            --input-placeholder: rgba(255, 255, 255, 0.7);
            --brands-section-bg: #0f172a;
            --who-section-bg: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
        }
        
        [data-theme="light"] {
            /* Light Theme */
            --primary-bg: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --secondary-bg: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            --tertiary-bg: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            --card-bg: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            --card-hover-bg: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --text-accent: #d97706;
            --border-color: rgba(30, 41, 59, 0.15);
            --border-accent: rgba(217, 119, 6, 0.4);
            --shadow-color: rgba(30, 41, 59, 0.1);
            --shadow-hover: rgba(30, 41, 59, 0.2);
            --nav-bg: rgba(248, 250, 252, 0.95);
            --footer-bg: #f1f5f9;
            --loss-bg: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            --stats-bg: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            --input-bg: rgba(30, 41, 59, 0.05);
            --input-border: rgba(30, 41, 59, 0.2);
            --input-text: #1e293b;
            --input-placeholder: #64748b;
            --brands-section-bg: #f8fafc;
            --who-section-bg: linear-gradient(135deg, #ffffff 0%, #f1f5f9 50%, #e2e8f0 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            direction: rtl;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            line-height: 1.8;
            color: var(--text-primary);
            background: var(--primary-bg);
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            direction: rtl;
            transition: all 0.3s ease;
        }
        
        * {
            font-family: 'Cairo', sans-serif !important;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .header {
            background: var(--secondary-bg);
            box-shadow: 0 2px 10px var(--shadow-color);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        /* Who Are We Section */
        .who-are-we-section {
            background: var(--who-section-bg);
            color: var(--text-primary);
            padding: 80px 0;
            text-align: center;
            box-shadow: 0 2px 8px var(--shadow-color);
        }
        
        .who-are-we-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .who-are-we-header {
            margin-bottom: 30px;
        }
        
        .who-are-we-header h2 {
            font-size: 42px;
            font-weight: 800;
            color: var(--text-accent);
            margin: 0;
            text-shadow: 0 0 10px var(--border-accent);
            letter-spacing: 1px;
        }
        
        .who-are-we-text {
            background: var(--input-bg);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }
        
        .who-are-we-text p {
            font-size: 20px;
            font-weight: 500;
            line-height: 1.8;
            color: var(--text-primary);
            margin: 0;
            text-align: right;
            direction: rtl;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            gap: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            order: 1;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .logo-image {
            height: 50px;
            width: auto;
            filter: drop-shadow(0 0 10px var(--border-accent));
            transition: all 0.3s ease;
        }
        
        .logo:hover .logo-image {
            transform: rotate(5deg);
            filter: drop-shadow(0 0 15px var(--border-accent)) drop-shadow(0 0 25px var(--border-accent));
        }
        
        .logo-text {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-accent);
            text-shadow: 0 0 10px var(--border-accent), 0 0 20px var(--border-accent), 0 0 30px var(--border-accent);
            animation: glow 2s ease-in-out infinite alternate;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            align-items: center;
            margin-right: auto;
            order: 3;
        }

        .nav-link {
            color: var(--text-primary);
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .nav-link:hover {
            color: var(--text-accent);
            background: var(--input-bg);
        }

        .nav-link.active {
            color: var(--text-accent);
            background: var(--input-bg);
        }
        
        .search-container {
            flex: 1;
            max-width: 450px;
            order: 2;
            margin: 0 20px;
        }
        
        .nav-search {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--input-border);
            border-radius: 12px;
            font-size: 16px;
            outline: none;
            background: var(--input-bg);
            color: var(--input-text);
            transition: all 0.3s ease;
            text-align: right;
            font-weight: 500;
        }
        
        .nav-search::placeholder {
            color: var(--input-placeholder);
            font-weight: 400;
        }
        
        .nav-search:focus {
            border-color: var(--text-accent);
            background: var(--input-bg);
            box-shadow: 0 0 15px var(--border-accent);
            transform: translateY(-2px);
        }
        
        .nav-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            order: 3;
        }
        
        .theme-toggle {
            background: none;
            border: 2px solid var(--border-color);
            color: var(--text-secondary);
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            position: relative;
        }
        
        .theme-toggle:hover {
            background: var(--input-bg);
            border-color: var(--border-accent);
            color: var(--text-accent);
            transform: scale(1.1);
        }
        
        .theme-icon {
            width: 20px;
            height: 20px;
            transition: all 0.3s ease;
            position: absolute;
        }
        
        .moon-icon {
            opacity: 0;
            transform: rotate(180deg);
        }
        
        [data-theme="light"] .sun-icon {
            opacity: 0;
            transform: rotate(180deg);
        }
        
        [data-theme="light"] .moon-icon {
            opacity: 1;
            transform: rotate(0deg);
        }
        
        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        
        .nav-link:hover {
            color: var(--text-accent);
            background: var(--input-bg);
            border-color: var(--border-accent);
        }
        
        @keyframes glow {
            from {
                text-shadow: 0 0 10px rgba(251, 191, 36, 0.5), 0 0 20px rgba(251, 191, 36, 0.3), 0 0 30px rgba(251, 191, 36, 0.2);
            }
            to {
                text-shadow: 0 0 15px rgba(251, 191, 36, 0.8), 0 0 25px rgba(251, 191, 36, 0.6), 0 0 35px rgba(251, 191, 36, 0.4);
            }
        }
        
        /* Brands Section */
        .brands-section {
            padding: 80px 0;
            background: var(--brands-section-bg);
            min-height: calc(100vh - 200px);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h2 {
            font-size: 42px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        
        .section-header p {
            font-size: 20px;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
            font-weight: 500;
        }
        
        .brands-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            padding: 20px 0;
        }
        
        .brand-card-container {
            perspective: 1000px;
            height: 420px;
        }
        
        .brand-card {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        
        .brand-card.flipped {
            transform: rotateY(180deg);
        }
        
        .brand-card-front,
        .brand-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            background: var(--card-bg);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 32px var(--shadow-color);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: all 0.4s ease;
        }
        
        .brand-card-back {
            transform: rotateY(180deg);
            background: var(--card-hover-bg);
        }
        
        .brand-card-container:hover .brand-card-front,
        .brand-card-container:hover .brand-card-back {
            transform: translateY(-15px) scale(1.02) rotateY(0deg);
            box-shadow: 0 25px 70px var(--shadow-hover);
            border-color: var(--border-accent);
        }
        
        .brand-card-container:hover .brand-card-back {
            transform: translateY(-15px) scale(1.02) rotateY(180deg);
        }
        
        .brand-card-front:hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/bloodyhand.png') no-repeat center center;
            background-size: cover;
            background-blend-mode: multiply;
            z-index: 2;
            opacity: 0;
            animation: bloodAppear 0.6s ease-in-out forwards;
            border-radius: 24px;
        }
        
        @keyframes bloodAppear {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 0.9;
                transform: scale(1);
            }
        }
        
        .brand-card-front:hover .brand-image img {
            filter: brightness(0.5) saturate(0.8);
        }
        
        .brand-card-front:hover .brand-content {
            background: var(--shadow-color);
        }
        
        .brand-card-front:hover .brand-name {
            color: var(--text-primary);
            text-shadow: 0 2px 8px var(--shadow-color);
        }
        
        .brand-image {
            height: 200px;
            background: var(--card-hover-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .brand-image img {
            max-width: 120px;
            max-height: 120px;
            object-fit: contain;
            transition: all 0.4s ease;
        }
        
        .brand-placeholder {
            width: 80px;
            height: 80px;
            background: var(--text-accent);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-bg);
            font-size: 32px;
            font-weight: 700;
        }
        
        .brand-content {
            padding: 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
            z-index: 3;
        }
        
        .brand-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            gap: 15px;
        }
        
        .brand-name {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            transition: all 0.3s;
            flex: 1;
            text-align: right;
            line-height: 1.4;
        }
        
        .impact-badge {
            padding: 8px 14px;
            border-radius: 25px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.4);
            flex-shrink: 0;
            text-align: center;
            min-width: 80px;
        }
        
        .impact-منخفض {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .impact-متوسط {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        
        .impact-عالي {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .impact-عالي-جداً {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            color: white;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 3px 12px rgba(153, 27, 27, 0.4);
            }
            50% {
                box-shadow: 0 6px 20px rgba(153, 27, 27, 0.7);
            }
        }
        
        .country-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-accent);
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 15px;
            direction: rtl;
        }
        
        .country-icon {
            width: 18px;
            height: 18px;
            fill: currentColor;
            margin-left: 5px;
        }
        
        .brand-description {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.7;
            flex: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            margin-bottom: 18px;
            text-align: right;
            font-weight: 500;
        }
        
        .brand-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
        }
        
        .view-more {
            color: var(--text-accent);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-right: auto;
        }
        
        .view-more:hover {
            color: var(--text-accent);
            transform: translateX(-4px);
        }
        
        .arrow-icon {
            width: 14px;
            height: 14px;
            fill: currentColor;
            transition: transform 0.3s;
            transform: scaleX(-1); /* Flip for RTL */
        }
        
        .view-more:hover .arrow-icon {
            transform: translateX(-2px) scaleX(-1);
        }
        
        /* Brand Card Back Styles */
        .brand-back-content {
            padding: 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 3;
        }
        
        .brand-back-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            gap: 15px;
        }
        
        .brand-full-description {
            flex: 1;
            margin-bottom: 18px;
        }
        
        .brand-full-description p {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.7;
            text-align: right;
            font-weight: 500;
            margin: 0;
        }
        
        .view-less {
            color: var(--text-accent);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-right: auto;
        }
        
        .view-less:hover {
            color: var(--text-accent);
            transform: translateX(-4px);
        }
        
        /* Stats Animation */
        .stat-number {
            transition: all 0.3s ease;
        }
        
        .stat-number.counting {
            color: var(--text-accent);
            transform: scale(1.1);
        }
        
        /* Stats Section */
        .stats-section {
            background: var(--stats-bg);
            padding: 60px 0;
            border-top: 1px solid var(--border-color);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }
        
        .stat-item {
            color: white;
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: 800;
            color: var(--text-accent);
            display: block;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-muted);
        }
        
        /* Why Boycott Section */
        .why-boycott-section {
            background: var(--primary-bg);
            padding: 100px 0;
            border-top: 1px solid var(--border-color);
        }
        
        .why-boycott-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .why-boycott-header h2 {
            font-size: 42px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        
        .why-boycott-header p {
            font-size: 20px;
            color: var(--text-muted);
            font-weight: 500;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .boycott-content {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .intro-text {
            text-align: center;
            margin-bottom: 50px;
            padding: 0 20px;
        }
        
        .intro-text h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-accent);
            margin-bottom: 20px;
            line-height: 1.4;
        }
        
        .intro-text p {
            font-size: 18px;
            color: var(--text-secondary);
            line-height: 1.8;
            font-weight: 500;
        }
        
        .companies-losses {
            margin-bottom: 50px;
        }
        
        .section-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }
        
        .loss-icon {
            font-size: 24px;
        }
        
        .section-title h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }
        
        .loss-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }
        
        .loss-card {
            background: var(--loss-bg);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            text-align: right;
        }
        
        .loss-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px var(--shadow-color);
            border-color: var(--border-accent);
        }
        
        .company-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .company-header h5 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            flex: 1;
            text-align: right;
        }
        
        .loss-amount {
            background: linear-gradient(135deg, #dc2626, #991b1b);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 3px 12px rgba(220, 38, 38, 0.3);
        }
        
        .loss-card p {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
            text-align: right;
            font-weight: 500;
        }
        
        .total-impact {
            background: var(--tertiary-bg);
            border-radius: 24px;
            padding: 40px;
            border: 2px solid var(--border-accent);
            box-shadow: 0 10px 40px var(--shadow-color);
            margin: 0 20px;
        }
        
        .impact-highlight {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            text-align: right;
        }
        
        .impact-icon {
            font-size: 32px;
            flex-shrink: 0;
            margin-top: 5px;
        }
        
        .impact-content h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-accent);
            margin-bottom: 15px;
        }
        
        .impact-content p {
            font-size: 18px;
            color: var(--text-secondary);
            line-height: 1.8;
            margin: 0;
            font-weight: 500;
        }
        
        .impact-content strong {
            color: var(--text-accent);
            font-weight: 800;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 20px;
        }
        
        .empty-state-icon {
            width: 100px;
            height: 100px;
            background: var(--card-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        
        .empty-state h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }
        
        .empty-state p {
            color: var(--text-muted);
            font-size: 18px;
            font-weight: 500;
        }
        
        /* Footer */
        .footer {
            background: var(--footer-bg);
            color: var(--text-muted);
            padding: 80px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 50px;
            margin-bottom: 50px;
        }
        
        .footer-section h3 {
            color: var(--text-primary);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: right;
        }
        
        .footer-section p {
            line-height: 1.8;
            margin-bottom: 20px;
            text-align: right;
            font-weight: 500;
        }
        
        .footer-links {
            list-style: none;
            text-align: right;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
            font-size: 15px;
        }
        
        .footer-links a:hover {
            color: var(--text-accent);
        }
        
        .footer-bottom {
            border-top: 1px solid var(--border-color);
            padding-top: 30px;
            text-align: center;
            font-size: 15px;
            font-weight: 500;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
            }
            
            .nav {
                flex-direction: column;
                gap: 20px;
                padding: 16px 0;
            }
            
            .search-container {
                max-width: 100%;
                order: 2;
                margin: 0;
            }
            
            .logo {
                order: 1;
                font-size: 28px;
            }
            
            .nav-actions {
                order: 3;
            }
            
            .brands-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .brand-card {
                height: auto;
                min-height: 380px;
            }
            
            .brand-header {
                flex-direction: column;
                align-items: flex-end;
                gap: 12px;
            }
            
            .brand-name {
                text-align: right;
            }
            
            .section-header h2 {
                font-size: 32px;
            }
            
            .section-header p {
                font-size: 18px;
            }
            
            .who-are-we-section {
                padding: 60px 0;
            }
            
            .who-are-we-header h2 {
                font-size: 32px;
            }
            
            .who-are-we-text {
                padding: 30px 25px;
            }
            
            .who-are-we-text p {
                font-size: 18px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            
            .stat-number {
                font-size: 36px;
            }
            
            .why-boycott-section {
                padding: 60px 0;
            }
            
            .why-boycott-header h2 {
                font-size: 32px;
            }
            
            .why-boycott-header p {
                font-size: 18px;
            }
            
            .intro-text h3 {
                font-size: 24px;
            }
            
            .intro-text p {
                font-size: 16px;
            }
            
            .loss-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .loss-card {
                padding: 25px;
            }
            
            .company-header {
                flex-direction: column;
                align-items: flex-end;
                gap: 12px;
            }
            
            .company-header h5 {
                font-size: 18px;
            }
            
            .total-impact {
                padding: 30px;
                margin: 0 10px;
            }
            
            .impact-highlight {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .impact-content h4 {
                font-size: 20px;
            }
            
            .impact-content p {
                font-size: 16px;
            }
        }
        
        .hidden {
            display: none !important;
        }
        
        /* RTL specific improvements */
        .search-container input[type="text"] {
            text-align: right;
        }
        
        .brand-content * {
            text-align: right;
        }
        
        .view-more {
            direction: ltr;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="#" class="logo">
                    <img src="{{ asset('images/logos/logo.svg') }}" alt="منصة إنسان" class="logo-image">
                    <span class="logo-text">منصة إنسان</span>
                </a>

                <div class="search-container">
                    <input type="text" class="nav-search" placeholder="البحث في الشركات..." id="searchInput">
                </div>

                <div class="nav-links">
                    <a href="#who-are-we" class="nav-link">من نحن</a>
                    <a href="#why-boycott" class="nav-link">لماذا نقاطع</a>
                    <a href="#brands" class="nav-link">الشركات</a>
                    <button class="theme-toggle" onclick="toggleTheme()" aria-label="تغيير المظهر">
                        <svg class="theme-icon sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"/>
                            <path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42m12.72-12.72l1.42-1.42"/>
                        </svg>
                        <svg class="theme-icon moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                        </svg>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Who Are We Section -->
    <section id="who-are-we" class="who-are-we-section">
        <div class="container">
            <div class="who-are-we-content">
                <div class="who-are-we-header">
                    <h2>من نحن</h2>
                </div>
                <div class="who-are-we-text">
                    <p>منصة إنسان هي منصة غير ربحية تهدف إلى نشر ثقافة المقاطعة و زيادة وعي المستهلك لمنتجات الشركات الداعمة للإحتلال الصهيوني.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" data-target="74">0</span>
                    <span class="stat-label">شركة مستهدفة</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-target="9">0</span>
                    <span class="stat-label">دولة متورطة</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-target="25">0</span>
                    <span class="stat-label">شركة عالية التأثير</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number special-stat">∞</span>
                    <span class="stat-label">التزامنا بالمقاطعة</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Boycott Section -->
    <section id="why-boycott" class="why-boycott-section">
        <div class="container">
            <div class="why-boycott-header">
                <h2>لماذا المقاطعة؟</h2>
                <p>تأثير مقاطعة الشركات الداعمة للاحتلال على اقتصادها العالمي</p>
            </div>
            
            <div class="boycott-content">
                <div class="intro-text">
                    <h3>خسائر الشركات الداعمة لإسرائيل بسبب المقاطعة</h3>
                    <p>شهدت العديد من الشركات العالمية التي اعتُبرت داعمة لإسرائيل خسائر مالية كبيرة نتيجة حملات المقاطعة الواسعة في الدول العربية والإسلامية، خاصة منذ أواخر عام 2023. وفيما يلي أبرز الخسائر المسجلة:</p>
                </div>
            </div>

            <div class="companies-losses">
                <div class="section-title">
                    <span class="loss-icon">🔻</span>
                    <h4>الشركات المتضررة:</h4>
                </div>

                <div class="loss-grid">
                    <div class="loss-card">
                        <div class="company-header">
                            <h5>ستاربكس (Starbucks)</h5>
                            <span class="loss-amount">-11 مليار دولار</span>
                        </div>
                        <p>فقدت أكثر من 11 مليار دولار من قيمتها السوقية، وسجّلت شركتها في ماليزيا خسائر فصلية تُقدّر بـ 8.8 مليون دولار نتيجة تراجع الإيرادات بنسبة 35%.</p>
                    </div>

                    <div class="loss-card">
                        <div class="company-header">
                            <h5>ماكدونالدز (McDonald's)</h5>
                            <span class="loss-amount">-7 مليار دولار</span>
                        </div>
                        <p>خسرت ما يقارب 7 مليار دولار من قيمتها السوقية، بسبب مقاطعات واسعة بعد تقارير عن دعم الجيش الإسرائيلي.</p>
                    </div>

                    <div class="loss-card">
                        <div class="company-header">
                            <h5>كوكاكولا (Coca‑Cola)</h5>
                            <span class="loss-amount">-600 مليون دولار</span>
                        </div>
                        <p>تجاوزت خسائرها 600 مليون دولار، نتيجة انخفاض المبيعات في دول مثل بنغلادش وباكستان.</p>
                    </div>

                    <div class="loss-card">
                        <div class="company-header">
                            <h5>بيبسكو وبروكتر آند جامبل</h5>
                            <span class="loss-amount">-9.9 مليار دولار</span>
                        </div>
                        <p>سجلت انخفاضًا مشتركًا في الأرباح قُدّر بـ 9.9 مليار دولار خلال الربع الرابع من عام 2023 مقارنة بالربع السابق.</p>
                    </div>

                    <div class="loss-card">
                        <div class="company-header">
                            <h5>مجموعة أمريكانا (KFC & Pizza Hut)</h5>
                            <span class="loss-amount">-50% من الأرباح</span>
                        </div>
                        <p>انخفضت أرباحها بنسبة تقارب 50% في الربع الأول من عام 2024.</p>
                    </div>

                    <div class="loss-card">
                        <div class="company-header">
                            <h5>يونيليفر (Unilever)</h5>
                            <span class="loss-amount">تراجع كبير</span>
                        </div>
                        <p>شهدت تراجعًا كبيرًا في المبيعات في إندونيسيا نتيجة المقاطعة.</p>
                    </div>
                </div>
            </div>

            <div class="total-impact">
                <div class="impact-highlight">
                    <span class="impact-icon">📊</span>
                    <div class="impact-content">
                        <h4>التقديرات الإجمالية:</h4>
                        <p>الخسائر الإجمالية المجمعة للشركات المتضررة تُقدّر بما يزيد عن <strong>عشرات المليارات من الدولارات</strong>، خاصة في الأسواق العربية والإسلامية.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands Section -->
    <section id="brands" class="brands-section">
        <div class="container">
            <div class="section-header">
                <h2>الشركات المستهدفة</h2>
                <p>اكتشف الشركات المتواطئة مع الاحتلال وتأثيرها على القضية الفلسطينية</p>
            </div>
            
            @if($brands->count() > 0)
                <div class="brands-grid" id="brandsGrid">
                    @foreach($brands as $brand)
                        <div class="brand-card-container" data-category="{{ strtolower($brand->name) }}" data-country="{{ strtolower($brand->country ?? '') }}" data-impact="{{ $brand->impact }}">
                            <div class="brand-card">
                                <!-- Front of card -->
                                <div class="brand-card-front">
                                    <div class="brand-image">
                                        <img 
                                            src="{{ asset('storage/' . $brand->image_url) }}" 
                                            alt="{{ $brand->name }}" 
                                            loading="lazy"
                                            onerror="this.src='{{ asset('images/brands/no-logo.png') }}'"
                                        >
                                    </div>
                                    <div class="brand-content">
                                        <div class="brand-header">
                                            <h3 class="brand-name">{{ $brand->name }}</h3>
                                            <span class="impact-badge impact-{{ str_replace(' ', '-', $brand->impact) }}">
                                                {{ $brand->impact }}
                                            </span>
                                        </div>
                                        
                                        @if($brand->country)
                                            <div class="country-tag">
                                                <svg class="country-icon" viewBox="0 0 24 24">
                                                    <path d="M12 2L2 7v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                                                </svg>
                                                {{ $brand->country }}
                                            </div>
                                        @endif
                                        
                                        @if($brand->description)
                                            <p class="brand-description">{{ Str::limit($brand->description, 120) }}</p>
                                        @endif
                                        
                                        <div class="brand-footer">
                                            <a href="#" class="view-more" onclick="flipCard(event)">
                                                اقرأ المزيد
                                                <svg class="arrow-icon" viewBox="0 0 24 24">
                                                    <path d="M5 12h14m-7-7l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Back of card -->
                                <div class="brand-card-back">
                                    <div class="brand-back-content">
                                        <div class="brand-back-header">
                                            <h3 class="brand-name">{{ $brand->name }}</h3>
                                            <span class="impact-badge impact-{{ str_replace(' ', '-', $brand->impact) }}">
                                                {{ $brand->impact }}
                                            </span>
                                        </div>
                                        
                                        @if($brand->country)
                                            <div class="country-tag">
                                                <svg class="country-icon" viewBox="0 0 24 24">
                                                    <path d="M12 2L2 7v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                                                </svg>
                                                {{ $brand->country }}
                                            </div>
                                        @endif
                                        
                                        @if($brand->description)
                                            <div class="brand-full-description">
                                                <p>{{ $brand->description }}</p>
                                            </div>
                                        @endif
                                        
                                        <div class="brand-footer">
                                            <a href="#" class="view-less" onclick="flipCard(event)">
                                                العودة
                                                <svg class="arrow-icon" viewBox="0 0 24 24" style="transform: scaleX(1);">
                                                    <path d="M19 12H5m7 7l-7-7 7-7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21l-4.35-4.35"></path>
                        </svg>
                    </div>
                    <h3>لم يتم العثور على شركات</h3>
                    <p>جرب تعديل كلمات البحث أو معايير التصفية</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>منصة إنسان</h3>
                    <p>منصة لمقاطعة الشركات الداعمة للاحتلال الإسرائيلي تضامناً مع الشعب الفلسطيني وقضيته العادلة. نؤمن بقوة المقاطعة الاقتصادية كوسيلة سلمية للضغط من أجل العدالة.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Card flip functionality
        function flipCard(event) {
            event.preventDefault();
            const card = event.target.closest('.brand-card');
            card.classList.toggle('flipped');
        }

        // Count up animation function
        function countUp(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            
            function updateCount() {
                start += increment;
                if (start < target) {
                    element.textContent = Math.floor(start);
                    requestAnimationFrame(updateCount);
                } else {
                    element.textContent = target;
                    element.classList.remove('counting');
                }
            }
            
            element.classList.add('counting');
            updateCount();
        }

        // Start stats animation
        function startStatsAnimation() {
            const statNumbers = document.querySelectorAll('.stat-number[data-target]');
            
            statNumbers.forEach(stat => {
                const target = parseInt(stat.dataset.target);
                countUp(stat, target);
            });
        }

        // Search functionality - real-time search without page reload
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            const brandCards = document.querySelectorAll('.brand-card-container');
            let visibleCount = 0;
            
            brandCards.forEach(card => {
                const brandName = card.querySelector('.brand-name').textContent.toLowerCase();
                const country = card.dataset.country || '';
                const impact = card.dataset.impact || '';
                const description = card.querySelector('.brand-description')?.textContent.toLowerCase() || '';
                
                if (searchTerm === '' || 
                    brandName.includes(searchTerm) || 
                    country.includes(searchTerm) || 
                    impact.includes(searchTerm) ||
                    description.includes(searchTerm)) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Show/hide empty state
            const emptyState = document.querySelector('.empty-state');
            const brandsGrid = document.querySelector('.brands-grid');
            if (visibleCount === 0 && searchTerm !== '') {
                if (!emptyState) {
                    const newEmptyState = document.createElement('div');
                    newEmptyState.className = 'empty-state';
                    newEmptyState.innerHTML = `
                        <div class="empty-state-icon">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="M21 21l-4.35-4.35"></path>
                            </svg>
                        </div>
                        <h3>لم يتم العثور على شركات</h3>
                        <p>جرب تعديل كلمات البحث</p>
                    `;
                    brandsGrid.parentNode.appendChild(newEmptyState);
                } else {
                    emptyState.classList.remove('hidden');
                }
                brandsGrid.style.display = 'none';
            } else {
                if (emptyState) {
                    emptyState.classList.add('hidden');
                }
                brandsGrid.style.display = 'grid';
            }
        });

        // Intersection Observer for stats animation
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    startStatsAnimation();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        // Theme toggle functionality
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize theme
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            
            // Start observing stats section for count-up animation
            const statsSection = document.querySelector('.stats-section');
            if (statsSection) {
                statsObserver.observe(statsSection);
            }

            // Count stats dynamically
            const totalBrands = document.querySelectorAll('.brand-card-container').length;
            const highImpactBrands = document.querySelectorAll('[data-impact="عالي"], [data-impact="عالي جداً"]').length;
            
            console.log(`Total brands: ${totalBrands}, High impact: ${highImpactBrands}`);
        });

        // Add CSS for hidden state
        const style = document.createElement('style');
        style.textContent = `
            .hidden {
                display: none !important;
            }
        `;
        document.head.appendChild(style);
    </script>
    <script>
        // Stats Animation
        function animateStats() {
            const stats = document.querySelectorAll('.stat-number:not(.special-stat)');
            
            stats.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                const duration = 2000; // Animation duration in milliseconds
                const step = target / (duration / 16); // Update every 16ms (60fps)
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current = Math.min(current + step, target);
                        stat.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        stat.textContent = target;
                    }
                };
                
                updateCounter();
            });
        }

        // Start animation when section is in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>
</html> 