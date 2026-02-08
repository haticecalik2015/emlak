<?php
include 'header.php';
?>

<style>
@media (min-width: 1200px) {
  #app {
    display: flex;
  }

  @supports (display: grid) {
    #app {
      display: grid;
      grid-template-columns: 1fr 1fr;
    }
  }
}
.article-header {
  background-image: url(assets/img/wolfields-family-home-475879_1920.jpg);
  background-position: center;
  background-size: cover;
  height: 60vh;
  position: relative;
}

@media (min-width: 600px) {
  .article-header {
    height: 10vh;
  }
}
@media (min-width: 1200px) {
  .article-header {
	/* height: 100vh; */
    height: 70vh;
    width: 50vw;
  }
}
.article-header-text {
  position: absolute;
  top: 1rem;
  right: 1rem;
  text-align: right;
  max-width: 40%;
}
.article-header-text h1,
.article-header-text h2 {
  color: white;
}

@media (min-width: 600px) {
  .article-header-text {
    max-width: 70%;
  }
}
.article-header-title {
  text-transform: uppercase;
  font-size: 2rem;
  line-height: 1;
  margin-bottom: 0;
}

@media (min-width: 600px) {
  .article-header-title {
    font-size: 5.25rem;
  }
}
.article-header-byline {
  font-weight: 400;
  font-size: 0.9rem;
}

@media (min-width: 600px) {
  .article-header-byline {
    font-size: 1.5rem;
  }
}
.article-text {
  padding: 1rem;
  max-width: 650px;
  margin: auto;
}

.article-text-lead {
  padding: 2rem 1rem;
}
.article-text-lead h3 {
  font-weight: 300;
  text-align: center;
  margin: 0;
  line-height: 1.5;
}
@media (min-width: 600px) {
  .article-text-lead h3 {
    text-align: right;
    font-size: 1.5rem;
  }
}
@media (min-width: 1200px) {
  .article-text-lead h3 {
    font-size: 1.1rem;
  }
}

@media (min-width: 600px) {
  .article-text-lead {
    padding: 3rem 0 3rem 2rem;
  }
}
@media (min-width: 1200px) {
  .article-text-lead {
    padding: 2rem 0 5rem 3rem;
  }
}
@media (min-width: 600px) {
  .article-text-content {
    -moz-columns: 2;
         columns: 2;
    -moz-column-width: 300px;
         column-width: 300px;
  }
  .article-text-content p:first-of-type {
    margin-top: 0;
  }
}
@media (min-width: 1200px) {
  .article-text-content {
    -moz-columns: 3;
         columns: 3;
    -moz-column-width: 100px;
         column-width: 100px;
  }
  .article-text-content p {
    font-size: 0.85rem;
  }
}

</style>

<h2>Hakkımızda</h2>




<!-- partial:index.partial.html -->
<div id="app">
  <header class="article-header">
    <div class="article-header-text">
      <h1 class="article-header-title">Örnek Emlak</h1>
      <h2 class="article-header-byline">Yönetimi</h2>
    </div>
  </header>
  <article class="article-text">
    <aside class="article-text-lead"> 
      <h3>Uzun yıllara dayanan tecrübemizle hizmetinizdeyiz. Emlak alım-satım sürecinde doğru rehberlik ve uzmanlık, hem zaman hem de para açısından tasarruf sağlar. Doğru gayrimenkul danışmanıyla çalışmak, bu süreci daha az stresli ve daha başarılı hale getirir.</h3>
    </aside>
    <article class="article-text-content">
<p> <h3><b> Emlak Alım-Satım ve Gayrimenkul Danışmanlığı </b></h3> </p>

<p> 
Emlak sektörü, çoğu insan için karmaşık ve bazen kafa karıştırıcı olabilir. Bu nedenle, emlak alım-satım sürecinde doğru kararlar almak için iyi bir gayrimenkul danışmanına ihtiyaç duyulabilir. 
 </p>
 
<p> <b> Emlak Alım-Satım Süreci </b> </p>

<p> 
Emlak alım-satımı sürecinin genel aşamaları:
</p>

<p>
    <b> 1- Araştırma ve Planlama: </b> İlk adım, ihtiyaçlarınıza ve bütçenize uygun bir mülk belirlemektir. Bu aşamada, potansiyel bölgeleri araştırarak ve piyasa koşullarını analiz ederek doğru seçimler yapabilirsiniz.<br>

    <b> 2- Gayrimenkul Danışmanı Seçimi:  </b> Profesyonel bir danışman, doğru mülkü bulmanıza ve pazarlık yapmanıza yardımcı olabilir. <br>

    <b> 3- Mülk İncelemesi:  </b> İlgilendiğiniz mülkleri yerinde incelemek, karar verme sürecinde kritik bir adımdır. Bu aşamada, mülkün fiziksel durumu, çevresi ve gelecekteki değer potansiyeli değerlendirilmelidir.<br>

    <b> 4- Teklif ve Pazarlık:  </b> Beğendiğiniz bir mülk bulduğunuzda fiyat üzerinde pazarlık yapmak da bir seçenektir.<br>

    <b> 5- Satın Alma İşlemleri:  </b> Anlaşmaya varıldığında, resmi satın alma belgelerinin hazırlanması gibi yasal işlemler gerçekleştirilir.<br>

    <b> 6-Teslimat:  </b> Son aşama, mülkün teslim alınması ve tapu devrinin gerçekleşmesidir. Bu aşamada, tüm belgeleri kontrol etmelisiniz.<br>


</p>


<p> <b> Neden Gayrimenkul Danışmanlığı? </b> </p>

<p> 
Bir gayrimenkul danışmanı, emlak alım-satım sürecinde pek çok fayda sağlamaktadır:
</p>

<p>
    <b> - Uzmanlık ve Bilgi: </b> Deneyimli bir danışman, piyasa trendleri, fiyat değerlendirmeleri ve mülklerin yasal durumları hakkında derinlemesine bilgiye sahiptir. </b><br>
    <b> - Zaman Tasarrufu: </b> Danışmanlar, ihtiyaçlarınıza uygun mülkleri daha hızlı bulmanıza yardımcı olabilir, böylece zamanınızı verimli kullanabilirsiniz. </b><br>
    <b> - Pazarlık Gücü: </b> Profesyonel danışmanlar, sizin adınıza pazarlık yaparak en iyi fiyatı ve şartları elde etmenizi sağlar. </b><br>
    <b> - Hukuki Destek: </b> Danışmanlar, yasal süreçlerde size rehberlik edebilir ve hatalı işlemlerden kaçınmanıza yardımcı olabilir. </b><br>

</p>

    </article>
  </article>
</div>
<!-- partial -->

<?php include 'footer.php'; ?>