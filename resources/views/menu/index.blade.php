@extends('template')
@section('content')

<style>
   @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

   * {
      margin: 0;
      padding: 0;
   }
   body {
      font-family: 'IBM Plex Sans', sans-serif;
      background-color: #ececec;
   }
   ul {
      list-style: none;
      margin: 0;
      padding: 0;
   }
   a {
      text-decoration: none;
      color: inherit;
   }
   .container {
      max-width: 1200px;
      margin: 0 auto;
   }
   .Header {
      padding: 10px 0px;
      background-color: #3d9266;
   }
   .Header__navbar ul {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
   }
   .Header__navbar ul li {
      padding: 10px 25px;
      font-size: 18px;
      color: #fff;
      text-transform: uppercase;
      font-weight: 400;
      transition: .3s ease-in-out;
   }
   .Header__navbar ul li:hover {
      color: #e6e6e6;
      transition: .3s ease-in-out;
   }
   .Header__navbar ul li span i {
      margin-left: 5px;
   }
   .linkMenu {
      opacity: 0;
      visibility: hidden;
      position: absolute;
      flex-wrap: wrap;
      width: 100%;
      min-height: 20px;
      background-color: #fff;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.185);
      top: 53px;
      padding: 20px;
      box-sizing: border-box;
      left: 0;
      transition: .3s ease-in-out;
   }
   .menuActive {
      opacity: 1;
      visibility: initial;
      transition: .3s ease-in-out;
   }
   .linkMenu__item ul {
      display: block !important;
   }
   .linkMenu__item ul li {
      padding: 3px 0px !important;
      transform: .3s ease-in-out;
   }
   .linkMenu__item--title ul li:hover a{
      color: #3d9266;
      transform: .3s ease-in-out;
   }
   .linkMenu__container {
      display: flex;
      align-items: stretch;
      flex-wrap: wrap;
   }
   .linkMenu__container > div {
      width: 25%;
      max-height: min-content;
   }
   .group-three-cols {
      grid-template-columns: repeat(3,1fr);
   }
   .linkMenu__container--group > div {
      margin-bottom: 15px;
   }
   .linkMenu__container--group > div:last-of-type {
      margin-bottom: 0;
   }
   .linkMenu__item--title a {
      color: #333;
      font-size: 18px;
      font-weight: 400;
   }
   .linkMenu__item--title-head {
      margin-bottom: 10px;
   }
   .linkMenu__item--title-head a {
      text-transform: uppercase;
      font-family: "Roboto", Sans-serif;
      font-size: 20px;
      font-weight: 600;
      color: #3d9266;
   }
   .linkMenu__item--imageContainer {
      display: grid;
      grid-template-rows: repeat(2,1fr);
      gap: 20px;
   }
   .linkMenu__item--imageContainer-image {
      max-width: 240px;
      margin-left: auto;
   }
   .linkMenu__item--imageContainer-image img {
      width: 100%;
   }
   .decoracion ul li {
      padding-top: 20px !important;
   }

   /* DRAG N DROP */

   .dragAndDrop {
      margin-top: 40px;
      max-width: 100%;
   }
   .lists {
      display: grid;
      grid-template-columns: repeat(4,1fr);
      background-color: #fff;
      width: 100%;
      max-width: 1100px;
      box-sizing: border-box;
      height: 100%;
   }
   .lists .list,
   .categoriesToChoose {

      display: flex;
      flex-flow: column;
      box-sizing: border-box;
      width: 100%;
      height: 100%;
      padding: 15px 10px;
      border-radius: 8px;
      transition: all 0.2s linear;
   }
   .lists .list {
      min-height: 200px;
   }
   .categoriesToChoose {
      background-color: rgba(0, 0, 0, 0.1);
      position: relative;
      max-height: 470px;
      overflow-y: scroll;
      padding-right: 0 !important;
   }
   .categoriesToChoose i {
      position: absolute;
      font-size: 20px;
      right: -27px;
      top: 50%;
      color: #3d9266;
   }
   .category-item {
      background-color: #fafafa;
      border-radius: 8px;
      padding: 15px 20px;
      text-align: left;
      margin: 4px 0px;
      box-sizing: border-box;
   }
   .optionsContainer {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      max-width: 1478px;
      margin: 0 auto;
      background: #fff;
      margin-bottom: 25px;
      border-radius: 8px;
      padding: 20px 25px;
   }
   .selectColumns,
   .selectCategory {
      display: flex;
      align-items: center;
   }
   .selectColumns label,
   .selectCategory label {
      font-size: 18px;
      font-weight: 400;
      margin-right: 15px;
   }
   .selectColumns select,
   .selectCategory select {
      max-width: 200px;
      width: 100%;
      padding: 5px 15px;
      border: 1px solid #3d9266;
      background-color: #3d926663;
      color: #3d9266;
      font-size: 18px;
      font-weight: 400;
      max-height: 36px;
      margin-right: 5px;
   }
   .selectCategory select {
      max-width: 200px;
      border: 1px solid #3d9266;
      background-color: #3d926663;
      color: #3d9266;
   }
   .category-item > div h4 {
      padding: 10px 15px;
      border-radius: 5px;
      background-color: #3d926663;
      color: #3d9266;
      font-weight: 600;
      transition: .3s ease-in-out;
      margin-bottom: 10px;
      text-transform: uppercase;
   }
   .hoverBGTitle {
      background-color: #3d9266 !important;
      color: #fff !important;
      transition: .3s ease-in-out;
   }
   .category-item > div ul {
      padding: 0px 15px;
   }
   .category-item > div ul li {
      padding: 3px 0px;
      font-size: 18px;
      font-weight: 300;
      text-transform: uppercase;
      font-family: 'Roboto', sans-serif;
   }
   .category-item > div ul li:hover {
      color: #3d9266;
      transition: .3s ease-in-out;
   }
   .linksContainer {
      display: grid;
      min-height: 470px;
      max-width: 1478px;
      margin: 0 auto;
      grid-template-columns: 1fr 16px 1100px;
      justify-content: center;
      gap: 40px;
   }
   .categoriesToChoose::-webkit-scrollbar {
      width: 10px;
   }
   .rightArrow {
      max-height: 470px;
      display: flex;
      align-items: center;
   }
   .defaultContainer {
      display: grid !important;
      grid-template-columns: repeat(1, 1fr) !important;
      gap: 20px;
   }
   .lds-grid {
   display: inline-block;
   position: relative;
   width: 80px;
   height: 80px;
   }
   .lds-grid div {
   position: absolute;
   width: 16px;
   height: 16px;
   border-radius: 50%;
   background: #fff;
   animation: lds-grid 1.2s linear infinite;
   }
   .lds-grid div:nth-child(1) {
   top: 8px;
   left: 8px;
   animation-delay: 0s;
   }
   .lds-grid div:nth-child(2) {
   top: 8px;
   left: 32px;
   animation-delay: -0.4s;
   }
   .lds-grid div:nth-child(3) {
   top: 8px;
   left: 56px;
   animation-delay: -0.8s;
   }
   .lds-grid div:nth-child(4) {
   top: 32px;
   left: 8px;
   animation-delay: -0.4s;
   }
   .lds-grid div:nth-child(5) {
   top: 32px;
   left: 32px;
   animation-delay: -0.8s;
   }
   .lds-grid div:nth-child(6) {
   top: 32px;
   left: 56px;
   animation-delay: -1.2s;
   }
   .lds-grid div:nth-child(7) {
   top: 56px;
   left: 8px;
   animation-delay: -0.8s;
   }
   .lds-grid div:nth-child(8) {
   top: 56px;
   left: 32px;
   animation-delay: -1.2s;
   }
   .lds-grid div:nth-child(9) {
   top: 56px;
   left: 56px;
   animation-delay: -1.6s;
   }
   @keyframes lds-grid {
   0%, 100% {
      opacity: 1;
   }
   50% {
      opacity: 0.5;
   }

   }
   .menu_list {
      position: relative;
   }
   .loading, .loadingSaveMenu {
      position: absolute;
      top: 0;
      left: 0;
      background: #00000046;
      width: 100%;
      height: 100%;
      display: none;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      color: white;
   }
   .loadingSaveMenu {
      background: #000000a1;
   }
</style>

<div class="dragAndDrop">
   <div class="optionsContainer">
      <div class="selectColumns">
         <label for="selectColumns">Seleccione las columnas que desea</label>
         <select name="selectColumns" id="selectColumns">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4" selected>4</option>
            <option value="5">5</option>
         </select>
      </div>
      <div class="selectCategory">
         <label for="selectCategory">Seleccione la categoria que desea</label>
         <select name="selectCategory" id="selectCategory">
            <option value="1">Decoración</option>
            <option value="11">Jardin</option>
            <option value="3">Mobiliario</option>
            <option value="40">Plantas</option>
            <option value="21">Hogar</option>
         </select>
         <button id="loadMenu" class="px-6 text-white py-2 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Cargar Menu</button>
      </div>

      {{-- <button id="updateMenu">Cargar Menu</button> --}}
   </div>
   <div class="linksContainer">
      <div class="categoriesToChoose">
         <div class="list defaultContainer"></div>
      </div>
      <div class="rightArrow">
         <i class="fas fa-arrow-right"></i>
      </div>
      <div class="menu_list">
         <div class="lists">
            <div class="list"></div>
            <div class="list"></div>
            <div class="list"></div>
            <div class="list"></div>
         </div>
         <div class="loading">
            <div class="lds-grid"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
            <span>Cargando Menu...</span>
         </div>
      </div>
   </div>
</div>
<form method="post" action="" id="saveMenu" class="flex items-center justify-center pt-6">
   @csrf
   <input type="hidden" name="menu_html" id="menu_html">
   <button type="submit" class="px-8 text-white py-3 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar Menu</button>
</form>
<div class="loadingSaveMenu">
   <div class="lds-grid"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
   <span>Guardando Menu...</span>
</div>
<script>
    let linksNavs = document.querySelectorAll(".Header__navbar ul li");

        function hideBody(){

            let getCurrentBody = document.querySelectorAll(".menuActive");

            getCurrentBody.forEach((hideCurrentBody)=>{
                hideCurrentBody.classList.remove("menuActive");
            })
        }


    linksNavs.forEach((linkNav)=>{
        linkNav.addEventListener("mouseover",()=>{

            let currentBodyActive = linkNav.getAttribute("nav-for");
            document.querySelector(`.${currentBodyActive}`).classList.add("menuActive");
        })
        linkNav.addEventListener("mouseout", ()=>{
            hideBody()
        })
    })

    // DRAGGABLE START
    const iniciarDrag = () => {
        const list_items = document.querySelectorAll(".category-item")
        const lists = document.querySelectorAll(".list")
        let columnsToDisplay = document.querySelector(".selectColumns select");

        let draggedItem = null;

        for (let i = 0; i < list_items.length; i++) {
            const item = list_items[i];

            item.addEventListener("dragstart", ()=>{
                draggedItem = item;

                setTimeout(()=>{
                    item.style.display = 'none';
                }, 0)
            });

            item.addEventListener("dragend", ()=>{

                setTimeout(()=>{
                    draggedItem.style.display = 'block';
                    draggedItem = null;
                }, 0)
            })

            for (let j = 0; j < lists.length; j++) {
                const list = lists[j];

                list.addEventListener("dragover", (e)=>{
                    e.preventDefault();
                })
                list.addEventListener("dragenter", (e)=>{
                    e.preventDefault();
                })
                list.addEventListener("drop", (e)=>{
                    list.append(draggedItem);
                    draggedItem.style.backgroundColor = "transparent"
                    draggedItem.style.padding = "0"
                })

            }

        }

        columnsToDisplay.addEventListener("change", ()=>{
            document.querySelector(".lists").style.gridTemplateColumns = `repeat(${columnsToDisplay.value}, 1fr)`
        })

    }

    let linkBodies = document.querySelectorAll(".itemBody");
    linkBodies.forEach((body) =>{
        body.addEventListener("mouseover", ()=>{
            body.firstChild.nextSibling.classList.add("hoverBGTitle")
        })
        body.addEventListener("mouseout", ()=>{
            body.firstChild.nextSibling.classList.remove("hoverBGTitle")
        })
    })

    document.getElementById("loadMenu").addEventListener("click", () => {
        document.querySelector(".loading").style.display = "flex";
        document.querySelectorAll(".category-item").forEach((cat_item) => {
            cat_item.remove();
        })
        const getMenuData = async () => {
            const resMenu = await fetch('/api/categories/' + document.getElementById("selectCategory").value);
            const dataMenu = await resMenu.json();
            if (dataMenu[0].menu_html) {
                document.querySelector(".lists").remove();
                const menuList = document.createElement("div");
                menuList.classList.add("lists");
                menuList.innerHTML = dataMenu[0].menu_html;
                document.querySelector(".menu_list").appendChild(menuList);
            }
            document.querySelector(".loading").style.display = "none";
        }
        getMenuData();

        const getCurrentMenu = async () => {
            const res = await fetch('/api/categories/parent/' + document.getElementById("selectCategory").value);
            const data = await res.json();
            data.forEach((category) => {
                let categoryItem = document.createElement('div');
                categoryItem.classList.add('category-item');
                categoryItem.setAttribute('draggable', "true")
                categoryItem.innerHTML = `
                <div class="itemBody catID-${category.id}">
                    <h4 class="linkTitle">
                        <a href=/categoria-producto/${category.slug}">${category.name}</a>
                    </h4>
                    <ul>
                    </ul>
                </div>
                `;
                document.querySelector(".list.defaultContainer").appendChild(categoryItem);
                if (category.children.length > 0) {
                    category.children.map((categoryChildren) => {
                        let cat_children = document.createElement("li");
                        cat_children.innerHTML = `<a href="">${categoryChildren.name}</a>`;
                        console.log(cat_children);
                        console.log(`.catID-${category.id}`);
                        document.querySelector(`.catID-${category.id} ul`).appendChild(cat_children);
                    })
                }
            })
            iniciarDrag();
        }

        getCurrentMenu();
    });

    document.getElementById("saveMenu").addEventListener("submit", (event)=> {
        event.preventDefault();
        document.querySelector(".loadingSaveMenu").style.display = "flex";
        let inputMenuHTML = document.getElementById("menu_html");
        inputMenuHTML.value = document.querySelector(".lists").innerHTML;
        (async function fetchData() {
            fetch("/api/categories/save_menu/"  + document.getElementById("selectCategory").value , {
                method: 'POST', // or 'PUT'
                body: JSON.stringify({"menu_html" : inputMenuHTML.value}), // data can be `string` or {object}!
                headers:{
                'Content-Type': 'application/json'
                }
            }).then(res => res.json())
            .catch(error => console.error('Error:', error))
            .then(response => {
                document.querySelector(".loadingSaveMenu").style.display = "none";
            });
        })();
        console.log(inputMenuHTML.value);
    })
</script>


@endsection


