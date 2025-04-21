@extends('backend.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3>Virtual Try-On: {{ $product->name }}</h3>
                </div>
                <div class="card-body">
                    <div class="try-on-container" style="position: relative; width: 640px; margin: 0 auto;">
                        <video id="video" width="640" height="480" autoplay playsinline style="transform: scaleX(-1);"></video>
                        <canvas id="canvas" width="640" height="480" style="position: absolute; top: 0; left: 0; transform: scaleX(-1);"></canvas>
                    </div>

                    <div class="text-center mt-3">
                        <button id="startCamera" class="btn btn-primary">Start Camera</button>
                        <button id="takePhoto" class="btn btn-success ms-2" disabled>Take Photo</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-core"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-converter"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/facemesh"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const startButton = document.getElementById('startCamera');
    const photoButton = document.getElementById('takePhoto');
    const glassesSrc = "{{ asset('uploads/products/' . $product->main_image) }}";

    let isRunning = false;
    let model = null;
    const glasses = new Image();
    glasses.src = glassesSrc;

    async function setupCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: 640,
                    height: 480
                }
            });
            video.srcObject = stream;
            return new Promise((resolve) => {
                video.onloadedmetadata = () => {
                    resolve(video);
                };
            });
        } catch (error) {
            console.error('Error accessing camera:', error);
            alert('Failed to access camera. Please ensure camera permissions are granted.');
        }
    }

    async function loadFaceMesh() {
        try {
            model = await facemesh.load({
                maxFaces: 1
            });
            return model;
        } catch (error) {
            console.error('Error loading face mesh model:', error);
            alert('Failed to load face detection model. Please refresh the page.');
        }
    }

    async function detectFace() {
        if (!isRunning) return;

        try {
            const predictions = await model.estimateFaces(video);
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            if (predictions.length > 0) {
                const keypoints = predictions[0].scaledMesh;

                // Get eye positions
                const leftEye = keypoints[33];
                const rightEye = keypoints[263];

                // Calculate glasses dimensions
                const eyeDistance = Math.abs(rightEye[0] - leftEye[0]);
                const glassesWidth = eyeDistance * 2.5;
                const glassesHeight = glassesWidth * 0.4;

                // Calculate position
                const centerX = (leftEye[0] + rightEye[0]) / 2;
                const centerY = (leftEye[1] + rightEye[1]) / 2;

                // Draw glasses
                ctx.drawImage(
                    glasses,
                    centerX - glassesWidth / 2,
                    centerY - glassesHeight / 2,
                    glassesWidth,
                    glassesHeight
                );
            }
        } catch (error) {
            console.error('Error in face detection:', error);
        }

        requestAnimationFrame(detectFace);
    }

    startButton.addEventListener('click', async () => {
        startButton.disabled = true;
        startButton.textContent = 'Loading...';

        try {
            await setupCamera();
            model = await loadFaceMesh();

            video.play();
            isRunning = true;
            detectFace();

            photoButton.disabled = false;
            startButton.textContent = 'Camera Active';
        } catch (error) {
            console.error('Setup failed:', error);
            startButton.disabled = false;
            startButton.textContent = 'Start Camera';
            alert('Failed to start virtual try-on. Please refresh and try again.');
        }
    });

    photoButton.addEventListener('click', () => {
        // Create a temporary canvas for the final image
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const tempCtx = tempCanvas.getContext('2d');

        // Draw the video frame
        tempCtx.scale(-1, 1);
        tempCtx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height);
        tempCtx.scale(-1, 1);

        // Draw the glasses overlay
        tempCtx.drawImage(canvas, 0, 0);

        // Create download link
        const link = document.createElement('a');
        link.download = 'virtual-try-on.png';
        link.href = tempCanvas.toDataURL('image/png');
        link.click();
    });
});
</script>
@endsection

