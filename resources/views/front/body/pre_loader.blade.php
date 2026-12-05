<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center sg-preloader-backdrop">
        <div class="preloader-inner position-relative">
            <div class="sg-preloader-stage text-center">
                <div class="sg-preloader-orbit-wrap">
                    <span class="sg-preloader-ripple sg-preloader-ripple-1"></span>
                    <span class="sg-preloader-ripple sg-preloader-ripple-2"></span>
                    <span class="sg-preloader-ring"></span>
                    <div class="sg-preloader-badge">
                        <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" class="sg-preloader-logo" />
                    </div>
                </div>
                <div class="sg-preloader-shadow"></div>
                <div class="sg-preloader-brand">
                    Smart <span>Groceries</span>
                </div>
                <div class="sg-preloader-bar">
                    <span class="sg-preloader-bar-fill"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .sg-preloader-backdrop {
        background: radial-gradient(circle at center, #ffffff 0%, #f4fbf7 100%) !important;
    }

    .sg-preloader-stage {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .sg-preloader-orbit-wrap {
        position: relative;
        width: 112px;
        height: 112px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-preloader-ripple {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 2px solid rgba(59, 183, 126, 0.35);
        animation: sgPreloaderRipple 2s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    }

    .sg-preloader-ripple-2 {
        animation-delay: 0.9s;
    }

    .sg-preloader-ring {
        position: absolute;
        inset: 4px;
        border-radius: 50%;
        border: 3px solid rgba(59, 183, 126, 0.14);
        border-top-color: #3bb77e;
        border-right-color: #f59e0b;
        animation: sgPreloaderSpin 1.15s cubic-bezier(0.55, 0.15, 0.45, 0.85) infinite;
    }

    .sg-preloader-badge {
        position: relative;
        z-index: 2;
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 12px 30px rgba(37, 61, 78, 0.12), 0 0 0 1px rgba(59, 183, 126, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 13px;
        animation: sgPreloaderFloat 1.6s ease-in-out infinite;
    }

    .sg-preloader-logo {
        width: 100% !important;
        height: 100% !important;
        max-width: 56px !important;
        max-height: 56px !important;
        object-fit: contain;
        display: block;
    }

    .sg-preloader-shadow {
        width: 46px;
        height: 8px;
        margin-top: 8px;
        border-radius: 50%;
        background: rgba(37, 61, 78, 0.14);
        filter: blur(2px);
        animation: sgPreloaderShadow 1.6s ease-in-out infinite;
    }

    .sg-preloader-brand {
        margin-top: 14px;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #253d4e;
        font-family: 'Outfit', 'Inter', sans-serif;
    }

    .sg-preloader-brand span {
        color: #3bb77e;
    }

    .sg-preloader-bar {
        width: 120px;
        height: 4px;
        margin-top: 10px;
        border-radius: 999px;
        background: rgba(59, 183, 126, 0.16);
        overflow: hidden;
        position: relative;
    }

    .sg-preloader-bar-fill {
        position: absolute;
        top: 0;
        left: -45%;
        width: 45%;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #3bb77e, #f59e0b, #3bb77e);
        animation: sgPreloaderSlide 1.2s ease-in-out infinite;
    }

    @keyframes sgPreloaderSpin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes sgPreloaderFloat {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-6px) scale(1.04); }
    }

    @keyframes sgPreloaderShadow {
        0%, 100% { transform: scaleX(1); opacity: 0.9; }
        50% { transform: scaleX(0.72); opacity: 0.45; }
    }

    @keyframes sgPreloaderRipple {
        0% { transform: scale(0.85); opacity: 0.65; }
        100% { transform: scale(1.45); opacity: 0; }
    }

    @keyframes sgPreloaderSlide {
        0% { left: -45%; }
        100% { left: 105%; }
    }
</style>
