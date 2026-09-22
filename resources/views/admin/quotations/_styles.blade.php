<style>
    .settings-header {
        background: linear-gradient(135deg, var(--rn-teal-700), var(--rn-teal-900));
        border-radius: 16px;
        padding: 24px 32px;
        color: #fff;
        margin-bottom: 22px;
        box-shadow: 0 10px 28px rgba(10, 65, 71, .18);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .settings-header::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 160px;
        height: 160px;
        background: rgba(225, 85, 79, .18);
        border-radius: 50%;
    }

    .settings-header h1 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        margin: 0;
        font-size: 1.5rem;
    }

    .settings-header p {
        margin: 4px 0 0;
        color: rgba(255, 255, 255, .8);
        font-size: .9rem;
    }

    .btn-rn-back {
        background: rgba(255, 255, 255, .12) !important;
        border: 1.5px solid rgba(255, 255, 255, .5) !important;
        color: #fff !important;
        border-radius: 9px;
        padding: 9px 18px;
        font-weight: 600 !important;
        transition: background .18s ease, transform .18s ease;
        position: relative;
        z-index: 1;
    }

    .btn-rn-back:hover {
        background: rgba(255, 255, 255, .22) !important;
        color: #fff !important;
        transform: translateY(-2px);
    }

    .settings-section {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(10, 65, 71, .08);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .settings-section .card-header {
        background: linear-gradient(90deg, var(--rn-teal-600), var(--rn-teal-700)) !important;
        border: none !important;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 22px;
    }

    .settings-section .card-header .icon-badge {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(255, 255, 255, .16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        color: #fff;
    }

    .settings-section .card-title {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1.02rem;
        line-height: 1.3 !important;
        color: #fff;
    }

    .settings-section .card-body {
        padding: 26px;
        background: #fff;
    }

    .settings-section .form-group label {
        color: var(--rn-teal-900);
        font-weight: 600;
        font-size: .87rem;
        margin-bottom: 6px;
    }

    .settings-section .form-control {
        border: 1px solid #DCEBEA;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: .92rem;
        transition: border-color .18s ease, box-shadow .18s ease;
        background: var(--rn-mint-50);
    }

    .settings-section .form-control:focus {
        border-color: var(--rn-teal-600);
        box-shadow: 0 0 0 3px rgba(20, 128, 138, .14);
        background: #fff;
    }

    .settings-save-bar {
        display: flex;
        justify-content: flex-end;
        padding: 16px 0 0;
        margin-top: 10px;
        border-top: 1px solid var(--rn-mint-100);
    }

    .btn-rn-save {
        background: linear-gradient(135deg, var(--rn-coral-500), var(--rn-coral-600));
        border: none;
        color: #fff;
        border-radius: 9px;
        padding: 10px 26px;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(225, 85, 79, .3);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .btn-rn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(225, 85, 79, .38);
        color: #fff;
    }
</style>