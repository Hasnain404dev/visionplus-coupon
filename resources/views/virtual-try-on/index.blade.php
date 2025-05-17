@extends('frontend.layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                  <div class="card-header">
                        <h3>Virtual Try-On: {{ $product->name }}</h3>
                        <div class="product-meta">
                            <a href="{{ route('frontend.productDetail', $product->slug) }}" class="btn btn-sm btn-outline-secondary">
                                ← Back to Product Details
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="try-on-container position-relative mx-auto" style="width: 640px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                            <video id="video" width="640" height="480" autoplay playsinline
                                style="transform: scaleX(-1); display: block;"></video>
                            <canvas id="canvas" width="640" height="480"
                                style="position: absolute; top: 0; left: 0; transform: scaleX(-1); pointer-events: none;"></canvas>
                        </div>

                        <!-- Size Controls -->
                        <div class="controls mt-3 p-3 bg-light rounded">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Frame Width</label>
                                    <input type="range" class="form-range" id="widthControl" min="0.5" max="1.5"
                                        step="0.01" value="1.0">
                                    <span id="widthValue">100%</span> of face width
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Frame Height</label>
                                    <input type="range" class="form-range" id="heightControl" min="0.5"
                                        max="1.2" step="0.01" value="0.82">
                                    <span id="heightValue">82%</span> of face height
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Vertical Position</label>
                                    <input type="range" class="form-range" id="positionControl" min="0.05"
                                        max="0.3" step="0.01" value="0.10">
                                    <span id="positionValue">10%</span> adjustment
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button id="startCamera" class="btn btn-primary">Start Camera</button>
                            {{-- <button id="takePhoto" class="btn btn-success ms-2" disabled>Take Photo</button> --}}
                            <button id="stopCamera" class="btn btn-danger ms-2" disabled>Stop Camera</button>
                        </div>

                        <div id="error-message" class="alert alert-danger mt-3" style="display: none;"></div>
                        <div id="loading-message" class="alert alert-info mt-3">
                            <p>Loading virtual try-on system...</p>
                            <p>Please make sure:</p>
                            <ul>
                                <li>You're using Chrome or Edge browser</li>
                                <li>Camera permissions are enabled</li>
                                <li>You're on a secure (HTTPS) connection</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@3.11.0/dist/tf.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/@tensorflow-models/face-landmarks-detection@0.0.1/dist/face-landmarks-detection.js">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const ctx = canvas.getContext('2d');
            const startButton = document.getElementById('startCamera');
            const stopButton = document.getElementById('stopCamera');
            const errorMessage = document.getElementById('error-message');
            const loadingMessage = document.getElementById('loading-message');

            // Correct path for public/uploads/products
           const glassesSrc = "{{ asset('uploads/products/virtual_try_on/' . $product->virtual_try_on_image) }}";
            console.log('Glasses image path:', glassesSrc);

            let isRunning = false;
            let model = null;
            let stream = null;
            const glasses = new Image();

            // Configuration with your requested defaults
            let widthPercent = 1.0; // 100% of face width
            let heightPercent = 0.82; // 82% of face height
            let verticalOffset = 0.10; // 10% adjustment

            // Show loading message initially
            loadingMessage.style.display = 'block';

            // Load glasses image first
            glasses.onload = function() {
                console.log('Glasses image loaded successfully');
                loadingMessage.style.display = 'none';
            };

            glasses.onerror = function() {
                showError('Failed to load glasses image. Please check the image exists at: ' + glassesSrc);
                console.error('Error loading glasses image');
                loadingMessage.style.display = 'none';
            };
            glasses.src = glassesSrc;
            glasses.crossOrigin = "Anonymous";

            // Setup control event listeners
            document.getElementById('widthControl').addEventListener('input', function(e) {
                widthPercent = parseFloat(e.target.value);
                document.getElementById('widthValue').textContent = Math.round(widthPercent * 100) + '%';
            });

            document.getElementById('heightControl').addEventListener('input', function(e) {
                heightPercent = parseFloat(e.target.value);
                document.getElementById('heightValue').textContent = Math.round(heightPercent * 100) + '%';
            });

            document.getElementById('positionControl').addEventListener('input', function(e) {
                verticalOffset = parseFloat(e.target.value);
                document.getElementById('positionValue').textContent = Math.round(verticalOffset * 100) +
                    '%';
            });

            async function setupCamera() {
                try {
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        throw new Error('Camera API not supported in this browser');
                    }

                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: 640,
                            height: 480,
                            facingMode: 'user'
                        },
                        audio: false
                    });

                    video.srcObject = stream;

                    return new Promise((resolve) => {
                        video.onloadedmetadata = () => {
                            video.play();
                            resolve(video);
                        };
                    });
                } catch (error) {
                    console.error('Error accessing camera:', error);
                    showError('Failed to access camera. Please ensure camera permissions are granted. ' + error
                        .message);
                    throw error;
                }
            }

            async function loadFaceDetectionModel() {
                try {
                    loadingMessage.textContent = 'Loading face detection model...';
                    await tf.ready();
                    model = await faceLandmarksDetection.load(
                        faceLandmarksDetection.SupportedPackages.mediapipeFacemesh, {
                            maxFaces: 1
                        }
                    );
                    console.log('Face detection model loaded');
                    return model;
                } catch (error) {
                    console.error('Error loading face detection model:', error);
                    showError('Failed to load face detection model. Please refresh the page. ' + error.message);
                    throw error;
                }
            }

            function showError(message) {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
                loadingMessage.style.display = 'none';
            }

            function hideError() {
                errorMessage.style.display = 'none';
            }

            async function detectFace() {
                if (!isRunning) return;

                try {
                    const predictions = await model.estimateFaces({
                        input: video,
                        returnTensors: false,
                        flipHorizontal: false,
                        predictIrises: true
                    });

                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    if (predictions.length > 0) {
                        const keypoints = predictions[0].scaledMesh;
                        const leftEye = keypoints[33];
                        const rightEye = keypoints[263];

                        // Calculate face dimensions
                        const faceWidth = Math.abs(keypoints[234][0] - keypoints[454][0]);
                        const faceHeight = Math.abs(keypoints[10][1] - keypoints[152][1]);
                        const eyeDistance = Math.abs(rightEye[0] - leftEye[0]);

                        // Apply your specified sizing (100%, 82%, 10%)
                        const glassesWidth = faceWidth * widthPercent;
                        const glassesHeight = faceHeight * heightPercent;

                        // Calculate position with your 10% vertical adjustment
                        const centerX = (leftEye[0] + rightEye[0]) / 2;
                        const centerY = ((leftEye[1] + rightEye[1]) / 2) + (eyeDistance * verticalOffset);

                        // Draw glasses with rotation
                        ctx.save();
                        ctx.globalAlpha = 0.9;
                        const angle = Math.atan2(rightEye[1] - leftEye[1], rightEye[0] - leftEye[0]);
                        ctx.translate(centerX, centerY);
                        ctx.rotate(angle);
                        ctx.drawImage(
                            glasses,
                            -glassesWidth / 2,
                            -glassesHeight / 2,
                            glassesWidth,
                            glassesHeight
                        );
                        ctx.restore();
                    }
                } catch (error) {
                    console.error('Face detection error:', error);
                    showError('Adjustment error. Please try again.');
                }

                requestAnimationFrame(detectFace);
            }

            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
                isRunning = false;
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                startButton.disabled = false;
                stopButton.disabled = true;
                startButton.textContent = 'Start Camera';
            }

            startButton.addEventListener('click', async () => {
                startButton.disabled = true;
                startButton.textContent = 'Loading...';
                hideError();
                loadingMessage.style.display = 'block';
                loadingMessage.textContent = 'Initializing camera and face detection...';

                try {
                    await setupCamera();
                    model = await loadFaceDetectionModel();

                    isRunning = true;
                    loadingMessage.style.display = 'none';
                    detectFace();

                    // photoButton.disabled = false;
                    stopButton.disabled = false;
                    startButton.textContent = 'Camera Active';
                } catch (error) {
                    console.error('Setup failed:', error);
                    stopCamera();
                    showError('Failed to start virtual try-on. ' + error.message);
                }
            });



            stopButton.addEventListener('click', stopCamera);

            // Clean up on page unload
            window.addEventListener('beforeunload', stopCamera);
        });
    </script>
@endsection
