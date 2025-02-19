import { provide, ref } from "vue";
export default {
    setStorage(key, value = null, set = false) {
        if (set) {
            if (value === "toggle") {
                localStorage.setItem(key, !JSON.parse(localStorage.getItem(key)));
            } else {
                localStorage.setItem(key, value);
            }
        } else {
            const getStorageByKey = JSON.parse(localStorage.getItem(key));
            if (getStorageByKey !== null && getStorageByKey !== undefined) {
                return getStorageByKey;
            } else {
                localStorage.setItem(key, JSON.stringify(false));
                return false;
            }
        }
    },
    setDarkMode(payload = null) {
        this.setStorage("dark", payload !== null ? payload : "toggle", true);
        const dark = this.setStorage("dark");
        if (typeof document !== undefined) {
            document.body.classList[dark ? "add" : "remove"]("dark-scrollbars");
            document.documentElement.classList[dark ? "add" : "remove"]("dark");
        }
    },
    langSwitch(lang = null) {
        let htmlEl = document.querySelector("html");
        console.log(lang)
        if (lang) {
            if (lang === "ar") {
                htmlEl.setAttribute("dir", "rtl");
                this.setStorage(
                    "lang",
                    JSON.stringify({ id: "ar", name: "Arabic" }),
                    true
                );
                document.cookie =
                    "lang=" +
                    JSON.stringify({
                        id: "ar",
                        name: "Arabic",
                    }) +
                    ";domain=" +
                    window.location.hostname +
                    ";path=/";
            } else {
                htmlEl.setAttribute("dir", "ltr");
                this.setStorage(
                    "lang",
                    JSON.stringify({ id: "en", name: "English" }),
                    true
                );
                document.cookie =
                    "lang=" +
                    JSON.stringify({
                        id: "en",
                        name: "English",
                    }) +
                    ";domain=" +
                    window.location.hostname +
                    ";path=/";
            }
        } else {
            if (this.setStorage("lang") && this.setStorage("lang").id === "ar") {
                htmlEl.setAttribute("dir", "ltr");
                this.setStorage(
                    "lang",
                    JSON.stringify({ id: "en", name: "English" }),
                    true
                );
                document.cookie =
                    "lang=" +
                    JSON.stringify({
                        id: "en",
                        name: "English",
                    }) +
                    ";domain=" +
                    window.location.hostname +
                    ";path=/";
            } else {
                htmlEl.setAttribute("dir", "rtl");
                this.setStorage(
                    "lang",
                    JSON.stringify({ id: "ar", name: "Arabic" }),
                    true
                );
                document.cookie =
                    "lang=" +
                    JSON.stringify({
                        id: "ar",
                        name: "Arabic",
                    }) +
                    ";domain=" +
                    window.location.hostname +
                    ";path=/";
            }
        }
    },
    setAsideMenuGroup(key, action = false) {
        if (action) {
            const AsideMenuGroup = this.setStorage("AsideMenuGroup")
                ? this.setStorage("AsideMenuGroup")
                : {};
            if (AsideMenuGroup) {
                AsideMenuGroup[key] = AsideMenuGroup.hasOwnProperty(key)
                    ? !AsideMenuGroup[key]
                    : true;
            }
            this.setStorage("AsideMenuGroup", JSON.stringify(AsideMenuGroup), true);
        } else {
            if (
                this.setStorage("AsideMenuGroup") !== undefined &&
                this.setStorage("AsideMenuGroup")[key] !== undefined
            ) {
                return this.setStorage("AsideMenuGroup")[key];
            } else {
                const AsideMenuGroup = this.setStorage("AsideMenuGroup")
                    ? this.setStorage("AsideMenuGroup")
                    : {};
                AsideMenuGroup[key] = true;
                this.setStorage("AsideMenuGroup", JSON.stringify(AsideMenuGroup), true);

                return false;
            }
        }
    },
    resizeImg(e){
        let parent=e.target.closest(".container_imgs")
        if(e.target.tagName === 'IMG' && !e.target.closest("div").classList.contains("resize_img")){
            e.target.closest("div").classList.add("resize_img")
            parent.querySelector("svg").classList.add("resizeImg_close_btn")
        }
        if((e.target.closest("svg")?.classList.contains("close_btn")||e.target.classList.contains("close_btn")) && parent.getElementsByClassName('resize_img')){
            e.target.classList.remove("resizeImg_close_btn");
            parent.querySelector('.resize_img').classList.remove("resize_img")
        }
    },
    tooltip(e){
        document.documentElement.style.setProperty('--tooltipTop', `${e.target.getBoundingClientRect().bottom}px`)

        document.documentElement.style.setProperty('--tooltipLeft', `${e.target.getBoundingClientRect().left + e.target.getBoundingClientRect().width + e.target.getBoundingClientRect().right}px`)
    },
    onlyNumber(e) {
        if (!/\d/.test(e.key) && e.key !== '.') return e.preventDefault();
    },
    changeType(e){
        let type=e.target.getAttribute('data-fees');

        document.querySelectorAll(`[data-fees]`).forEach((el)=>{
            if(el.getAttribute('data-fees') != type){
                el.classList.remove('active-type-btn')
                el.classList.remove('default-type-btn')
            }else{
                el.classList.add('active-type-btn')
            }
        })

        document.querySelectorAll(`[data-fees-con]`).forEach((el)=>{
            if(el.getAttribute('data-fees-con') != type){
                el.classList.remove('active-type')
                el.classList.remove('default-type')
            }else{
                el.classList.add('active-type')
            }
        })
    }
};

