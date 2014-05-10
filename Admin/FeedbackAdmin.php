<?php

namespace Axioma\FeedbackBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Route\RouteCollection;

class FeedbackAdmin extends Admin
{
    protected $baseRouteName = 'feedback';
    protected $baseRoutePattern = 'feedback';

    public function getExportFormats()
    {
        return array();
    }

    public function getIcon()
    {
        return 'bundles/feedback/icons/feedback.png';
    }

    protected function configureRoutes(RouteCollection $collection)
    {
        $collection
            ->remove('create');
    }

    /**
     * @param \Sonata\AdminBundle\Form\FormMapper $formMapper
     *
     * @return void
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add('name', 'text', array('read_only' => true, 'required' => false, 'label' => 'Имя'))
            ->add('email', 'text', array('read_only' => true, 'required' => false, 'label' => 'Эл. почта'))
            ->add('phone', 'text', array('read_only' => true, 'required' => false, 'label' => 'Телефон'))
            ->add('content', 'textarea', array('read_only' => true, 'required' => false, 'label' => 'Текст'))
            ->add('createdAt', null, array('disabled' => true, 'label' => 'Дата создания'))
            ->add('ipAddress', 'text', array('read_only' => true, 'required' => false, 'label' => 'IP'))
            ->add('checked', null, array('read_only' => false, 'required' => false, 'label' => 'Обработан?'));
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\ListMapper $listMapper
     *
     * @return void
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('name', null, array('label' => 'Имя'))
            ->add('email', null, array('label' => 'Эл. почта'))
            ->add('createdAt', null, array('label' => 'Дата создания'))
            ->add('checked', null, array('editable' => true, 'label' => 'Обработан?'))
            ->add(
                '_action',
                'actions',
                array(
                    'label' => 'Операции',
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array(),
                    )
                )
            );
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\DatagridMapper $datagridMapper
     *
     * @return void
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('name', null, array('label' => 'Имя'))
            ->add('email', null, array('label' => 'Эл. почта'))
            ->add('checked', null, array('label' => 'Обработан?'))
            ->add(
                'createdAt',
                'doctrine_orm_datetime_range',
                array('label' => 'Дата создания'),
                null,
                array(
                    'date_widget' => 'single_text',
                    'time_widget' => 'single_text',
                    'attr' => array(
                        'style' => 'width: 150px'
                    ))
            );
    }

    /**
     * {@inheritDoc}
     */
    public function configure()
    {
        parent::configure();

        $this->datagridValues['_sort_by']    = 'createdAt';
        $this->datagridValues['_sort_order'] = 'DESC';
    }
}