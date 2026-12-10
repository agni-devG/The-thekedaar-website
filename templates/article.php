<section class="articles-section">
  <div class="article-wrapper">
    <h2>Trust Them, If Not Us.</h2>
    <div class="articles">
      <a href="https://www.instagram.com/p/DTc7n_Dkb-i/?knvt=aG55eXgxcXVlejZp&img_index=4" id="article-1" class="article-item" aria-label="Read article: Article 1">
          <img src="/assets/images/articles/article-1.webp" alt="Article 1">
          <span class="article-item-cta">Read article</span>
      </a>
      <a href="https://thearchitectsdiary.com/architects-in-delhi-ncr-20-design-firms-from-tad-discovery/?fbclid=PAVERFWAWDYr1leHRuA2FlbQIxMABwZG9mAmZkaWQWUTqVP7bLyC3VHE1Nr3fwBsK-bStJxnNydGMGYXBwX2lkDzEyNDAyNDU3NDI4NzQxNAABpxp_mXF1GLZ-MNvAOxaoUnPmUqc3Ga8RP0sjboRezM4IqoV8Ftv18XZNxgbj_aem_KwazW1R39MXDYLpAmruEKg" id="article-2" class="article-item" aria-label="Read article: Article 2">
          <img src="/assets/images/articles/article-3.webp" alt="Article 2">
          <span class="article-item-cta">Read article</span>
      </a>
      <a href="https://www.instagram.com/p/DOVMLgAkyqU/?gwpx=MTBldjNueXd1cW5ibQ%3D%3D" id="article-3" class="article-item" aria-label="Read article: Article 3">
          <img src="/assets/images/articles/article-2.webp" alt="Article 3">
          <span class="article-item-cta">Read article</span>
      </a>
    </div>
  </div>
</section>


<style>

  .article-wrapper h2{
    font-size: 96px;
    text-align: center;
    margin-bottom: 80px;
  }

  .articles-section{
    padding: 120px 40px;
  }
  .articles{
    display: flex;
    max-width: 100vw;
    gap: 40px;
    align-items: flex-end;
    justify-content: center;
  }
  
  .article-item img{
    width: 100%;
    height: auto;
    object-fit: cover;
  }

  .article-item{
    display: block;
    position: relative;
    overflow: hidden;
    color: inherit;
    text-decoration: none;
  }

  .article-item-cta{
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.77);
    color: #fff;
    font-size: 16px;
    opacity: 0;
    transition: opacity 220ms ease;
  }

  @media (hover: hover) and (pointer: fine){
    .article-item:hover .article-item-cta{ opacity: 1; }
  }

  .article-item:focus-visible .article-item-cta{ opacity: 1; }

  #article-1, #article-3{
    max-width: 295px;
  }

  #article-2{
    max-width: 550px;
  }

  @media (max-width: 1024px){
    .articles-section{ padding: 80px 24px; }
    .article-wrapper h2{
      font-size: clamp(40px, 8vw, 72px);
      margin-bottom: 40px;
    }
    .articles{
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
      align-items: stretch;
    }
    #article-2{
      grid-column: 1 / -1;
      grid-row: 1;
      max-width: none;
    }
    #article-1, #article-3{
      max-width: none;
      grid-row: 2;
    }
    .article-item img{
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .article-item-cta{
      opacity: 1;
      background: linear-gradient(transparent 50%, rgba(0, 0, 0, 0.62));
      align-items: flex-end;
      justify-content: flex-start;
      padding: 12px;
      font-size: 14px;
    }
    #article-2 img{ aspect-ratio: 16 / 9; }
    #article-1 img, #article-3 img{ aspect-ratio: 4 / 5; }
  }

  @media (max-width: 600px){
    .articles-section{ padding: 56px 16px; }
    .article-wrapper h2{
      font-size: clamp(34px, 10vw, 48px);
      margin-bottom: 28px;
    }
    .articles{ gap: 20px; }
    .article-item-cta{
      opacity: 1;
      background: linear-gradient(transparent 50%, rgba(0, 0, 0, 0.62));
      align-items: flex-end;
      justify-content: flex-start;
      padding: 12px;
      font-size: 14px;
    }
  }



</style>
