<?php
if(!defined('_PHP_DOT_PRO') || _PHP_DOT_PRO!='ebdbf06090f7fcd532551060tfb9a5543'){exit;}
class box 
{
    static function goto_($page,$alert="")
    {
     ?>
    	<script type="text/javascript">
    	<?php
    	 if($alert!="")
    	 {
    	  print("alert(".json_encode((string)$alert).");");
    	 }
    	 ?>
    	location.href=<?php print(json_encode((string)$page)); ?>;
    	</script>
     <?php
    }
    /**
     * Validate the target of a "link" content record and make it
     * root-relative. Off-site and script URLs are rejected, and relative
     * targets can no longer resolve back into the current pretty URL.
     */
    public static function safe_link_url($url)
    {
        $url=trim((string)$url);
        if($url==='')
        {
            return '';
        }
        if(preg_match('#^(?:javascript|data|vbscript|file):#i',$url))
        {
            return '';
        }
        if(substr($url,0,2)==='//' || preg_match('#^https?://#i',$url))
        {
            $parts=parse_url((substr($url,0,2)==='//'?'http:':'').$url);
            $host=strtolower(preg_replace('#:\d+$#','',isset($parts['host'])?$parts['host']:''));
            $current=strtolower(preg_replace('#:\d+$#','',isset($_SERVER['HTTP_HOST'])?$_SERVER['HTTP_HOST']:''));
            if($host==='' || $host!==$current)
            {
                return '';
            }
            $url=(isset($parts['path'])?$parts['path']:'/').(isset($parts['query'])?'?'.$parts['query']:'');
        }
        return '/'.preg_replace('#^[./]+#','',$url);
    }
    function alert($msg)
    {
    	if($msg!="")
    	 {
    	 	?>
    		<script type="text/javascript">
    		<?php
    		print("alert('".$msg."');");
    		?></script><?php
    	 }
    }
    static function href($uri='',$div='bTarTd')
    {
        //$return=str_replace('?','?page='.$this->params[page].'&'.$this->uri.'&',$link_self);
        $return="javascript:hpReq.getData('main.php?d='+new Date().getTime()+'&".$uri."','$div');";
        //$return="_.get('main.php?d='+new Date().getTime()+'&".$uri."',function(data){_('#".$div."').html(data);});";
        return $return;
    }
    static function href_req($uri='',$div='bTarTd')
    {
        //$return=str_replace('?','?page='.$this->params[page].'&'.$this->uri.'&',$link_self);
        //$return="javascript:hpReq.getData('main.php?d='+new Date().getTime()+'&".$uri."','$div');";
        $return.="_('#".$div."').html('<div style=\'background:#ffffff;width:30%;margin-right:auto;margin-left:auto;text-align:center\'><img src=\'images/loading.gif\' border=\'0\'/></div>');";
        $return.="_.get('main.php?d='+new Date().getTime()+'&".$uri."',function(data){_('#".$div."').html(data);});";
        return $return;
    }
    static function post($form='',$div='bTarTd')

    {
        $return="javascript:post('$form','$div');";
        return $return;
    }
    static function popup($uri='')

    {
        $return="javascript:Ajax_Windows.openMainWindow('main.php?d='+new Date().getTime()+'&".$uri."','','Window');";
        return $return;
    }
    static function showSuccesMessage($url,$pars,$mess = "تمت العملية بنجاح",$img='good_or_tick.png',$div='bTarTd')

    {
		?>		
		<center><img src="images/<?=$img;?>" /><? echo($mess);?></center>
        <script language="javascript">
        setTimeout("window.top.hpReq.getData('<? echo($url);?>?d='+new Date().getTime()+'<? echo($pars);?>','<?=$div;?>')",500);
        setTimeout('window.parent.Ajax_Windows.closeMainWindow()',700);
        </script>
		<?		
    }	
}?>