<!-- theme setting start -->
<div class="theme-settings">
    <button onclick="openSetting()" class="setting-sidebar btn" id="setting-icon">
        <i class="ri-sound-module-line"></i>
        التخصيص
    </button>
</div>

<div class="scroll-setting-box">
    <div id="setting_box" class="setting-box">
        <a href="#!" class="overlay" onclick="closeSetting()"></a>
        <div class="setting-title">
            <h4>سمات الموقع</h4>
            <a href="#!" class="close-icon" onclick="closeSetting()">
                <i class="ri-close-line"></i>
            </a>
        </div>

        <div class="setting_box_body">
            <div class="setting-section">
                <div class="setting-inner-title">
                    <h5>RTL Mode</h5>
                    <p>Change Language Direction</p>
                </div>
                <div class="form-check form-switch">
                    <input type="checkbox" role="switch" id="rtlmode" class="form-check-input">
                </div>
            </div>
            <div class="setting-section">
                <div class="setting-inner-title">
                    <h5>Dark Mode</h5>
                    <p>Switch Between Light And Dark Mode</p>
                </div>
                <div class="form-check form-switch">
                    <input type="checkbox" role="switch" id="darkmode" class="form-check-input">
                </div>
            </div>
            <div class="setting-section">
                <div class="setting-inner-title">
                    <a target="_blank" href="">الادمن </a>
                    <p>لوحة تحكم المسؤول</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- theme setting end -->
