@extends('layouts.app-bo')
@section('title', __("app.assign_training_by_users"))

@section('content')
<div class="main-content container-fluid">
    <div class="assign-maintenance">
        <div class="assign-maintenance__bar"></div>
        <div class="assign-maintenance__body">
            <div class="assign-maintenance__copy">
                <span class="assign-maintenance__badge">
                    <i class="ti ti-clock"></i>
                    Temporairement indisponible
                </span>

                <br><br><br>
                <p class="assign-maintenance__kicker">Assignation de formations en masse</p>
                <h1>Une maintenance<br>est en cours.</h1>
                <br><br><br>

                <p>La fonctionnalité d’<strong>assignation de formations en masse</strong> a été temporairement désactivée pour une maintenance.</p>
                <br><br><br>
                <p>Nous prévoyons de la réactiver une fois l’investigation et les corrections terminées.</p>
               
            </div>
            <div class="assign-maintenance__art" aria-hidden="true">
                <span class="assign-maintenance__dot assign-maintenance__dot--1"></span>
                <span class="assign-maintenance__dot assign-maintenance__dot--2"></span>
                <span class="assign-maintenance__plus assign-maintenance__plus--1"></span>
                <span class="assign-maintenance__plus assign-maintenance__plus--2"></span>
                <div class="assign-maintenance__tool">
                    <i class="ti ti-tool"></i>
                </div>
                <div class="assign-maintenance__pause">
                    <i class="ti ti-player-pause"></i>
                </div>
            </div>
        </div>
        <div class="assign-maintenance__foot">
            <i class="ti ti-heart"></i>
            <span>Merci de votre patience et de votre compréhension.</span>
        </div>
    </div>
    <p class="assign-maintenance__caption">PAELO · Assignation de formations en masse</p>
</div>
<style>
.assign-maintenance {
    max-width: 1040px;
    margin: 28px auto 0;
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(31, 45, 80, 0.06);
}
.assign-maintenance__bar {
    height: 4px;
    background: linear-gradient(90deg, #7b61ff 0%, #5b8cff 55%, #7aa6ff 100%);
}
.assign-maintenance__body {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 34px 40px 22px;
}
.assign-maintenance__copy {
    max-width: 640px;
}
.assign-maintenance__badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #f8f1e4;
    color: #9a6a2f;
    font-size: 13px;
    font-weight: 600;
}
.assign-maintenance__kicker {
    margin: 22px 0 8px;
    color: #7d8da3;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.assign-maintenance h1 {
    margin: 0 0 18px;
    color: #1c2742;
    font-size: 46px;
    line-height: 1.12;
    font-weight: 800;
}
.assign-maintenance__copy p {
    margin: 0 0 16px;
    color: #5d6d84;
    font-size: 20px;
    line-height: 1.55;
}
.assign-maintenance__home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    background: #2f6bff;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
}
.assign-maintenance__home:hover {
    background: #2457d6;
    color: #fff;
}
.assign-maintenance__art {
    position: relative;
    flex: 0 0 250px;
    height: 230px;
}
.assign-maintenance__art::before {
    content: "";
    position: absolute;
    inset: 8px 0 8px 16px;
    border-radius: 50%;
    background: radial-gradient(circle, #eef3ff 0%, #f7f9ff 68%, transparent 70%);
}
.assign-maintenance__tool {
    position: absolute;
    top: 24px;
    left: 42px;
    width: 158px;
    height: 158px;
    border-radius: 34px;
    background: linear-gradient(160deg, #f8faff 0%, #e7efff 100%);
    border: 1px solid #e6eeff;
    box-shadow: 0 16px 30px rgba(120, 150, 210, 0.16);
    display: flex;
    align-items: center;
    justify-content: center;
}
.assign-maintenance__tool i {
    font-size: 86px;
    background: linear-gradient(160deg, #5b8cff 0%, #2f5bff 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.assign-maintenance__pause {
    position: absolute;
    right: 6px;
    bottom: 26px;
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 8px 18px rgba(120, 150, 210, 0.28);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #7aa2ff;
    font-size: 20px;
}
.assign-maintenance__dot,
.assign-maintenance__plus {
    position: absolute;
    z-index: 1;
}
.assign-maintenance__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d5e2fb;
}
.assign-maintenance__dot--1 { top: 38px; left: 6px; }
.assign-maintenance__dot--2 { top: 24px; right: 16px; width: 6px; height: 6px; }
.assign-maintenance__plus {
    width: 12px;
    height: 12px;
    color: #c5d4ee;
}
.assign-maintenance__plus::before,
.assign-maintenance__plus::after {
    content: "";
    position: absolute;
    background: currentColor;
    border-radius: 2px;
}
.assign-maintenance__plus::before { left: 5px; top: 0; width: 2px; height: 12px; }
.assign-maintenance__plus::after { left: 0; top: 5px; width: 12px; height: 2px; }
.assign-maintenance__plus--1 { top: 14px; left: 58px; }
.assign-maintenance__plus--2 { right: 34px; bottom: 74px; }
.assign-maintenance__foot {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 16px 40px;
    border-top: 1px solid #eef2f7;
    color: #8b97a8;
    font-size: 17px;
}
.assign-maintenance__caption {
    margin: 18px 0 0;
    text-align: center;
    color: #9aa6b5;
    font-size: 13px;
}
@media (max-width: 768px) {
    .assign-maintenance__body {
        flex-direction: column;
        align-items: flex-start;
        padding: 28px 20px 12px;
    }
    .assign-maintenance h1 {
        font-size: 34px;
    }
    .assign-maintenance__copy p {
        font-size: 18px;
    }
    .assign-maintenance__art {
        align-self: center;
    }
    .assign-maintenance__foot {
        padding: 16px 20px;
    }
}
</style>
@endsection
