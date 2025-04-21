@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Virtual Try-On: {{ $product->name }}</h3>
    <div>
        <video id="video" width="640" height="480" autoplay muted></video>
        <canvas id="canvas" width="640" height="480" style="position: absolute; top: 0; left: 0;"></canvas>
    </div>
</div>

{{-- Load MediaPipe and TF --}}
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-core"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-converter"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/facemesh"></script>

<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const glassesSrc = "{{ asset('uploads/products/' . $product->main_image) }}";

    async function setupCamera() {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
        return new Promise(resolve => {
            video.onloadedmetadata = () => {
                resolve(video);
            };
        });
    }

    async function run() {
        await setupCamera();
        video.play();

        const model = await facemesh.load();
        const glasses = new Image();
        glasses.src = glassesSrc;

        async function render() {
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const predictions = await model.estimateFaces(video);

            if (predictions.length > 0) {
                predictions.forEach(pred => {
                    const keypoints = pred.scaledMesh;
                    const leftEye = keypoints[33];
                    const rightEye = keypoints[263];

                    const width = Math.abs(rightEye[0] - leftEye[0]) * 2;
                    const x = leftEye[0] - width / 4;
                    const y = leftEye[1] - width / 3;

                    ctx.drawImage(glasses, x, y, width, width / 2);
                });
            }

            requestAnimationFrame(render);
        }

        render();
    }

    run();
</script>
@endsection
