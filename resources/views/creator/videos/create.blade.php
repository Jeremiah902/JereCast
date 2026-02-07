<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Video - JereCast</title>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-bg: #0a0a0f;
            --card-bg: rgba(30, 41, 59, 0.85);
            --glass-bg: rgba(255, 255, 255, 0.08);
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
            --border-glow: rgba(102, 126, 234, 0.3);
            --shadow-glow: 0 20px 40px rgba(0, 0, 0, 0.4);
            --shadow-light: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.08) 0%, transparent 50%);
            z-index: -1;
        }

        /* Upload Animation */
        @keyframes uploadPulse {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.05); opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid var(--border-glow);
            box-shadow: var(--shadow-glow);
            overflow: hidden;
            position: relative;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--primary-gradient);
        }

        /* Header */
        .upload-header {
            padding: 40px 40px 20px;
            text-align: center;
            position: relative;
        }

        .upload-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .upload-header p {
            color: var(--text-muted);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .header-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }

        /* Form */
        .upload-form {
            padding: 0 40px 40px;
        }

        .form-section {
            margin-bottom: 40px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .form-section:hover {
            border-color: var(--border-glow);
            box-shadow: var(--shadow-light);
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .form-label span {
            color: #f5576c;
        }

        .form-label .label-icon {
            font-size: 1.3rem;
            opacity: 0.8;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(10, 15, 25, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        textarea.form-input {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        /* File Upload Areas */
        .upload-zone {
            border: 3px dashed rgba(102, 126, 234, 0.3);
            border-radius: 20px;
            padding: 50px 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            background: rgba(10, 15, 25, 0.4);
        }

        .upload-zone:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.1);
        }

        .upload-zone.active {
            border-color: #4facfe;
            background: rgba(79, 172, 254, 0.05);
            animation: uploadPulse 2s infinite;
        }

        .upload-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .upload-zone:hover .upload-icon {
            opacity: 1;
            transform: scale(1.1);
        }

        .upload-text h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--text-light);
        }

        .upload-text p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 5px;
        }

        .file-info {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            display: none;
        }

        .file-info.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Select Elements */
        .custom-select {
            position: relative;
        }

        .custom-select select {
            appearance: none;
            background: rgba(10, 15, 25, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 16px 50px 16px 20px;
            width: 100%;
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .custom-select select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .custom-select::after {
            content: '▼';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 0.8rem;
            pointer-events: none;
        }

        /* Tags Input */
        .tags-input-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            min-height: 50px;
            padding: 12px;
            background: rgba(10, 15, 25, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
        }

        .tag {
            background: rgba(102, 126, 234, 0.2);
            color: #667eea;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.2s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .tag-remove {
            cursor: pointer;
            font-size: 1.2rem;
            line-height: 1;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .tag-remove:hover {
            opacity: 1;
        }

        .tags-input {
            flex: 1;
            min-width: 100px;
            border: none;
            background: transparent;
            color: var(--text-light);
            font-size: 1rem;
            outline: none;
        }

        /* Submit Button */
        .submit-container {
            text-align: center;
            padding: 30px 0 20px;
        }

        .submit-btn {
            background: var(--primary-gradient);
            color: white;
            padding: 18px 50px;
            border: none;
            border-radius: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(-2px) scale(1.02);
        }

        .submit-btn .btn-icon {
            font-size: 1.3rem;
            transition: transform 0.3s ease;
        }

        .submit-btn:hover .btn-icon {
            transform: translateX(5px);
        }

        /* Back Link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            padding: 15px 25px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: translateX(-5px);
        }

        .back-link .link-icon {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .back-link:hover .link-icon {
            transform: translateX(-3px);
        }

        /* Progress Bar */
        .upload-progress {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 10px;
            display: none;
        }

        .progress-bar {
            height: 100%;
            background: var(--success-gradient);
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
            }
            
            .upload-header,
            .upload-form {
                padding: 30px 20px;
            }
            
            .upload-header h1 {
                font-size: 2.2rem;
            }
            
            .header-icon {
                font-size: 3rem;
            }
            
            .form-section {
                padding: 25px;
            }
            
            .upload-zone {
                padding: 40px 20px;
            }
            
            .upload-icon {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .container {
                border-radius: 20px;
            }
            
            .upload-header h1 {
                font-size: 1.8rem;
            }
            
            .submit-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Form Validation */
        .form-input.error {
            border-color: #f5576c;
            box-shadow: 0 0 0 3px rgba(245, 87, 108, 0.1);
        }

        .error-message {
            color: #f5576c;
            font-size: 0.9rem;
            margin-top: 8px;
            display: none;
        }

        .form-group.error .error-message {
            display: block;
            animation: slideDown 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="upload-header">
            <div class="header-icon">🎬</div>
            <h1>Upload New Video</h1>
            <p>Share your creativity with the world. Upload your video content in minutes.</p>
        </div>

        <form action="{{ route('creator.videos.store') }}" method="POST" enctype="multipart/form-data" class="upload-form" id="uploadForm">
            @csrf
            
            <!-- Video Details Section -->
            <div class="form-section">
                <div class="form-group">
                    <label for="title" class="form-label">
                        <span class="label-icon">📝</span>
                        Video Title <span>*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           class="form-input" 
                           placeholder="Enter an engaging title for your video"
                           required>
                    <div class="error-message">Please enter a video title</div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">
                        <span class="label-icon">📋</span>
                        Description
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-input" 
                        placeholder="Describe your video content, topics covered, and key points..."></textarea>
                </div>
            </div>

            <!-- Video Upload Section -->
            <div class="form-section">
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">🎥</span>
                        Video File <span>*</span>
                    </label>
                    <div class="upload-zone" id="videoUploadZone">
                        <div class="upload-icon">📤</div>
                        <div class="upload-text">
                            <h3>Drop your video here</h3>
                            <p>or click to browse files</p>
                            <p style="font-size: 0.85rem; margin-top: 10px;">MP4, MOV, AVI, MKV (Max 500MB)</p>
                        </div>
                        <input type="file" 
                               id="video" 
                               name="video" 
                               accept="video/*" 
                               required 
                               style="display: none;">
                        <div class="file-info" id="videoInfo"></div>
                    </div>
                    <div class="upload-progress" id="videoProgress">
                        <div class="progress-bar"></div>
                    </div>
                </div>
            </div>

            <!-- Thumbnail Upload Section -->
            <div class="form-section">
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">🖼️</span>
                        Thumbnail (Optional)
                    </label>
                    <div class="upload-zone" id="thumbnailUploadZone">
                        <div class="upload-icon">🖼️</div>
                        <div class="upload-text">
                            <h3>Upload thumbnail</h3>
                            <p>or click to browse images</p>
                            <p style="font-size: 0.85rem; margin-top: 10px;">JPEG, PNG, GIF (Max 2MB)</p>
                        </div>
                        <input type="file" 
                               id="thumbnail" 
                               name="thumbnail" 
                               accept="image/*" 
                               style="display: none;">
                        <div class="file-info" id="thumbnailInfo"></div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="form-section">
                <div class="form-group">
                    <label for="category_id" class="form-label">
                        <span class="label-icon">📂</span>
                        Category
                    </label>
                    <div class="custom-select">
                        <select id="category_id" name="category_id">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="visibility" class="form-label">
                        <span class="label-icon">🔒</span>
                        Visibility
                    </label>
                    <div class="custom-select">
                        <select id="visibility" name="visibility">
                            <option value="public">Public 🌐</option>
                            <option value="private">Private 🔒</option>
                            <option value="unlisted">Unlisted 🔗</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">🏷️</span>
                        Tags
                    </label>
                    <div class="tags-input-container" id="tagsContainer">
                        <input type="text" 
                               class="tags-input" 
                               id="tagsInput" 
                               placeholder="Type tags and press Enter (gaming, tutorial, funny)">
                    </div>
                    <input type="hidden" id="tags" name="tags">
                </div>
            </div>

            <!-- Submit Section -->
            <div class="submit-container">
                <button type="submit" class="submit-btn">
                    <span class="btn-icon">🚀</span>
                    Upload Video
                </button>
                <div style="margin-top: 30px;">
                    <a href="{{ route('creator.videos.index') }}" class="back-link">
                        <span class="link-icon">←</span>
                        Back to My Videos
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Video Upload Zone
            const videoUploadZone = document.getElementById('videoUploadZone');
            const videoInput = document.getElementById('video');
            const videoInfo = document.getElementById('videoInfo');
            const videoProgress = document.getElementById('videoProgress');
            
            videoUploadZone.addEventListener('click', () => videoInput.click());
            videoUploadZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                videoUploadZone.classList.add('active');
            });
            videoUploadZone.addEventListener('dragleave', () => {
                videoUploadZone.classList.remove('active');
            });
            videoUploadZone.addEventListener('drop', (e) => {
                e.preventDefault();
                videoUploadZone.classList.remove('active');
                if (e.dataTransfer.files.length) {
                    videoInput.files = e.dataTransfer.files;
                    handleVideoFile(videoInput.files[0]);
                }
            });
            
            videoInput.addEventListener('change', () => {
                if (videoInput.files.length) {
                    handleVideoFile(videoInput.files[0]);
                }
            });
            
            // Thumbnail Upload Zone
            const thumbnailUploadZone = document.getElementById('thumbnailUploadZone');
            const thumbnailInput = document.getElementById('thumbnail');
            const thumbnailInfo = document.getElementById('thumbnailInfo');
            
            thumbnailUploadZone.addEventListener('click', () => thumbnailInput.click());
            thumbnailUploadZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                thumbnailUploadZone.classList.add('active');
            });
            thumbnailUploadZone.addEventListener('dragleave', () => {
                thumbnailUploadZone.classList.remove('active');
            });
            thumbnailUploadZone.addEventListener('drop', (e) => {
                e.preventDefault();
                thumbnailUploadZone.classList.remove('active');
                if (e.dataTransfer.files.length) {
                    thumbnailInput.files = e.dataTransfer.files;
                    handleThumbnailFile(thumbnailInput.files[0]);
                }
            });
            
            thumbnailInput.addEventListener('change', () => {
                if (thumbnailInput.files.length) {
                    handleThumbnailFile(thumbnailInput.files[0]);
                }
            });
            
            // File Handlers
            function handleVideoFile(file) {
                if (!file.type.startsWith('video/')) {
                    alert('Please select a video file');
                    return;
                }
                
                videoInfo.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="font-size: 2rem;">🎥</div>
                        <div>
                            <strong style="display: block; margin-bottom: 5px;">${file.name}</strong>
                            <span style="color: var(--text-muted); font-size: 0.9rem;">
                                ${formatFileSize(file.size)} • ${file.type.split('/')[1].toUpperCase()}
                            </span>
                        </div>
                    </div>
                `;
                videoInfo.classList.add('show');
                
                // Simulate upload progress
                videoProgress.style.display = 'block';
                const progressBar = videoProgress.querySelector('.progress-bar');
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.random() * 10;
                    if (progress > 90) {
                        progress = 90;
                        clearInterval(interval);
                    }
                    progressBar.style.width = progress + '%';
                }, 100);
            }
            
            function handleThumbnailFile(file) {
                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    thumbnailInfo.innerHTML = `
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <img src="${e.target.result}" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                            <div>
                                <strong style="display: block; margin-bottom: 5px;">${file.name}</strong>
                                <span style="color: var(--text-muted); font-size: 0.9rem;">
                                    ${formatFileSize(file.size)} • ${file.type.split('/')[1].toUpperCase()}
                                </span>
                            </div>
                        </div>
                    `;
                    thumbnailInfo.classList.add('show');
                };
                reader.readAsDataURL(file);
            }
            
            // Tags Input
            const tagsInput = document.getElementById('tagsInput');
            const tagsContainer = document.getElementById('tagsContainer');
            const hiddenTagsInput = document.getElementById('tags');
            let tags = [];
            
            function addTag(tag) {
                tag = tag.trim();
                if (tag && !tags.includes(tag)) {
                    tags.push(tag);
                    updateTagsDisplay();
                    updateHiddenInput();
                }
            }
            
            function removeTag(tag) {
                tags = tags.filter(t => t !== tag);
                updateTagsDisplay();
                updateHiddenInput();
            }
            
            function updateTagsDisplay() {
                const tagElements = tags.map(tag => `
                    <div class="tag">
                        ${tag}
                        <span class="tag-remove" onclick="removeTag('${tag}')">×</span>
                    </div>
                `).join('');
                
                tagsContainer.innerHTML = tagElements + '<input type="text" class="tags-input" id="tagsInput" placeholder="Type tags and press Enter">';
                
                const newTagsInput = document.getElementById('tagsInput');
                newTagsInput.addEventListener('keydown', handleTagsInput);
                newTagsInput.focus();
            }
            
            function updateHiddenInput() {
                hiddenTagsInput.value = tags.join(',');
            }
            
            function handleTagsInput(e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    addTag(e.target.value);
                    e.target.value = '';
                } else if (e.key === 'Backspace' && !e.target.value && tags.length > 0) {
                    removeTag(tags[tags.length - 1]);
                }
            }
            
            tagsInput.addEventListener('keydown', handleTagsInput);
            
            // Form Validation
            const form = document.getElementById('uploadForm');
            const titleInput = document.getElementById('title');
            const videoFileInput = document.getElementById('video');
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Reset errors
                document.querySelectorAll('.form-group').forEach(group => {
                    group.classList.remove('error');
                });
                
                // Validate title
                if (!titleInput.value.trim()) {
                    titleInput.parentElement.classList.add('error');
                    isValid = false;
                }
                
                // Validate video file
                if (!videoFileInput.files.length) {
                    videoUploadZone.style.borderColor = '#f5576c';
                    videoUploadZone.style.boxShadow = '0 0 0 3px rgba(245, 87, 108, 0.1)';
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                } else {
                    // Show final upload progress
                    const progressBar = videoProgress.querySelector('.progress-bar');
                    let progress = 90;
                    const finalInterval = setInterval(() => {
                        progress += 1;
                        progressBar.style.width = progress + '%';
                        if (progress >= 100) {
                            clearInterval(finalInterval);
                        }
                    }, 50);
                }
            });
            
            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
            
            // Expose functions to global scope for inline event handlers
            window.removeTag = removeTag;
        });
    </script>
</body>
</html>