  <div class="left-sidebar">
            <h2>Category</h2>
            <div class="panel-group category-products" id="accordian"><!--category-productsr-->
 
                 <?php 
                      $current_category = isset($_GET['category']) ? $_GET['category'] : '';
                      $mydb->setQuery("SELECT * FROM `tblcategory`");
                      $cur = $mydb->loadResultList();
                     foreach ($cur as $result) {
                        $category_name = $result->CATEGORIES;
                        $is_active = ($current_category == $category_name) ? 'active' : '';
                        $url_category = urlencode($category_name);
                        $html_category = htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8');
                      echo ' <div class="categ panel panel-default">
                            <div class="panel-heading">
                              <h4 class="panel-title"><a href="index.php?q=product&category='.$url_category.'" class="'. $is_active .'">'.$html_category.'</a></h4>
                            </div>
                          </div>';
                      }
                  ?>
              
            </div><!--/category-products-->
 
            <div class="shipping text-center"><!--shipping-->
              <img src="images/home/shipping.jpg" alt="" />
            </div><!--/shipping-->
          
          </div>

 